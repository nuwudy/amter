<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected static function booted()
    {
        static::creating(function ($user) {
            \Illuminate\Support\Facades\Log::info('Creating User', ['role' => $user->role]);
            if (empty($user->role)) {
                $user->role = 'student';
                \Illuminate\Support\Facades\Log::info('Role set to student default');
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'plan_id',
        'level',
        'is_suspended',
        'last_session_id',
        'subscription_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'subscription_expires_at' => 'datetime',
            'is_suspended' => 'boolean',
        ];
    }

    public function plan(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function completedUnits(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'completed_units')->withTimestamps();
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class)->withPivot(['starts_at', 'ends_at', 'expires_at', 'payment_status'])->withTimestamps();
    }

    public function milestones(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function getNextIncompleteTrackUnit(?LearningTrack $track = null): ?TrackUnit
    {
        $track = $track ?? LearningTrack::getPrimaryTrack() ?? LearningTrack::where('is_active', true)->first();
        if (!$track) {
            return null;
        }

        $completedUnitIds = $this->completedUnits()->pluck('units.id')->toArray();

        // 1. Find first step in this track that is not completed
        $nextStep = $track->trackUnits()
            ->with(['unit', 'unit.courseSession'])
            ->whereNotIn('unit_id', $completedUnitIds)
            ->orderBy('step_number', 'asc')
            ->first();

        if ($nextStep) {
            return $nextStep;
        }

        // 2. If all steps completed, return the last step so user can review
        return $track->trackUnits()
            ->with(['unit', 'unit.courseSession'])
            ->orderBy('step_number', 'desc')
            ->first();
    }

    public function getNextIncompleteTrackUnitUrl(?LearningTrack $track = null): ?string
    {
        $step = $this->getNextIncompleteTrackUnit($track);
        if ($step && $step->unit_id) {
            return route('student.units.show', [
                'unit' => $step->unit_id,
                'track_id' => $step->learning_track_id,
            ]);
        }

        $primaryTrack = $track ?? LearningTrack::getPrimaryTrack() ?? LearningTrack::where('is_active', true)->first();
        if ($primaryTrack && $firstUrl = $primaryTrack->getFirstStepUrl()) {
            return $firstUrl;
        }

        $fallbackUnit = $this->getNextIncompleteUnit();
        return $fallbackUnit ? route('student.units.show', ['unit' => $fallbackUnit->id]) : null;
    }

    public function getNextIncompleteUnit()
    {
        // 1. Check Master Track first
        $trackStep = $this->getNextIncompleteTrackUnit();
        if ($trackStep && $trackStep->unit) {
            return $trackStep->unit;
        }

        // 2. Fallback to historical progression
        $lastCompletedId = $this->completedUnits()
            ->orderBy('completed_units.completed_at', 'desc')
            ->value('units.id');

        if (!$lastCompletedId) {
            return \App\Models\Unit::where('is_published', true)->orderBy('id', 'asc')->first();
        }

        return \App\Models\Unit::where('id', '>', $lastCompletedId)
            ->where('is_published', true)
            ->orderBy('id', 'asc')
            ->first();
    }

    public function getMasteryStreak(): int
    {
        $dates = $this->completedUnits()
            ->select(DB::raw('DATE(completed_units.completed_at) as date'))
            ->distinct()
            ->orderBy('date', 'desc')
            ->pluck('date');

        if ($dates->isEmpty()) return 0;

        $streak = 0;
        $currentDate = now()->startOfDay();

        // Check if they mastered something today or yesterday to keep streak alive
        if ($dates[0] != $currentDate->format('Y-m-d') && 
            $dates[0] != $currentDate->copy()->subDay()->format('Y-m-d')) {
            return 0;
        }

        $lastDate = null;
        foreach ($dates as $date) {
            $carbonDate = \Carbon\Carbon::parse($date);
            
            if ($lastDate === null || $carbonDate->diffInDays($lastDate) === 1) {
                $streak++;
                $lastDate = $carbonDate;
            } else {
                break;
            }
        }

        return $streak;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // Debugging Access
        \Illuminate\Support\Facades\Log::info('canAccessPanel Check', [
            'user' => $this->email,
            'role' => $this->role,
            'panel' => $panel->getId()
        ]);

        if ($panel->getId() === 'admin') {
            return strtolower(trim($this->role)) === 'admin';
        }

        if ($this->is_suspended) {
            return false;
        }

        if ($panel->getId() === 'student') {
            return true; // All authenticated users can see the student panel
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return strtolower(trim($this->role)) === 'admin';
    }

    public function hasActiveSubscription(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->hasActiveCourseEnrollment()) {
            return true;
        }

        return (bool) ($this->subscription_expires_at && $this->subscription_expires_at->isFuture());
    }

    public function isPaid(): bool
    {
        return $this->hasActiveSubscription();
    }

    public function isRegisteredOnly(): bool
    {
        return !$this->isAdmin() && !$this->isPaid();
    }

    public function getMembershipTypeAttribute(): string
    {
        if ($this->isAdmin()) {
            return 'Admin';
        }
        if ($this->hasActiveTrial()) {
            return 'Trial';
        }
        if ($this->hasExpiredTrial()) {
            return 'Expired Trial';
        }
        return $this->isPaid() ? 'Paid' : 'Registered';
    }

    public function englishEnrollment(): ?object
    {
        $englishCourse = Course::getEnglishCourse();

        $query = DB::table('course_user')->where('user_id', $this->id);

        if ($englishCourse) {
            $match = (clone $query)->where('course_id', $englishCourse->id)->first();
            if ($match) {
                return $match;
            }
        }

        return $query->orderByDesc('id')->first();
    }

    public function hasActiveCourseEnrollment(?Course $course = null): bool
    {
        $query = DB::table('course_user')->where('user_id', $this->id);

        if ($course) {
            $query->where('course_id', $course->id);
        }

        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        })->exists();
    }

    public function hasLifetimeCourseAccess(?Course $course = null): bool
    {
        $query = DB::table('course_user')
            ->where('user_id', $this->id)
            ->whereNull('expires_at');

        if ($course) {
            $query->where('course_id', $course->id);
        }

        return $query->exists();
    }

    public function hasActiveTrial(): bool
    {
        if ($this->isAdmin() || $this->hasLifetimeCourseAccess()) {
            return false;
        }

        if ($this->subscription_expires_at && $this->subscription_expires_at->isFuture()) {
            return false;
        }

        return DB::table('course_user')
            ->where('user_id', $this->id)
            ->whereNotNull('expires_at')
            ->where('expires_at', '>', now())
            ->exists();
    }

    public function activeTrialExpiresAt(): ?\Carbon\Carbon
    {
        if (!$this->hasActiveTrial()) {
            return null;
        }

        $expiresAt = DB::table('course_user')
            ->where('user_id', $this->id)
            ->whereNotNull('expires_at')
            ->where('expires_at', '>', now())
            ->orderByDesc('expires_at')
            ->value('expires_at');

        return $expiresAt ? \Carbon\Carbon::parse($expiresAt) : null;
    }

    public function trialDaysRemaining(): ?int
    {
        $expiresAt = $this->activeTrialExpiresAt();
        if (!$expiresAt) {
            return null;
        }

        return (int) max(1, ceil(now()->floatDiffInDays($expiresAt, false)));
    }

    public function hasExpiredTrial(): bool
    {
        if ($this->hasActiveSubscription()) {
            return false;
        }

        return DB::table('course_user')
            ->where('user_id', $this->id)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->exists();
    }

    public function grantEnglishTrial(?int $days = null): bool
    {
        $course = Course::getEnglishCourse();
        if (!$course) {
            return false;
        }

        if ($this->isAdmin() || $this->hasLifetimeCourseAccess($course) || ($this->subscription_expires_at && $this->subscription_expires_at->isFuture())) {
            return false;
        }

        $trialDays = max(1, $days ?? (int) config('services.promo.trial_days', 7));
        $expiresAt = now()->addDays($trialDays);

        $existing = DB::table('course_user')
            ->where('user_id', $this->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            $this->courses()->updateExistingPivot($course->id, [
                'starts_at' => $existing->starts_at ?? now(),
                'expires_at' => $expiresAt,
                'payment_status' => 'trial',
            ]);
        } else {
            $this->courses()->attach($course->id, [
                'starts_at' => now(),
                'expires_at' => $expiresAt,
                'payment_status' => 'trial',
            ]);
        }

        return true;
    }

    public function convertEnrollmentToPaid(?Course $course = null, ?\Carbon\Carbon $endsAt = null): void
    {
        $course = $course ?? Course::getEnglishCourse();

        if (!$course) {
            DB::table('course_user')
                ->where('user_id', $this->id)
                ->update([
                    'expires_at' => null,
                    'ends_at' => $endsAt,
                    'payment_status' => 'paid',
                    'updated_at' => now(),
                ]);
            return;
        }

        $exists = DB::table('course_user')
            ->where('user_id', $this->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($exists) {
            $this->courses()->updateExistingPivot($course->id, [
                'expires_at' => null,
                'ends_at' => $endsAt,
                'payment_status' => 'paid',
            ]);
        } else {
            $this->courses()->attach($course->id, [
                'starts_at' => now(),
                'ends_at' => $endsAt,
                'expires_at' => null,
                'payment_status' => 'paid',
            ]);
        }
    }

    public function getEnrollmentStatusLabelAttribute(): string
    {
        if ($this->isAdmin()) {
            return 'Admin';
        }

        if ($this->hasLifetimeCourseAccess() || ($this->subscription_expires_at && $this->subscription_expires_at->isFuture())) {
            return 'Paid / Lifetime';
        }

        if ($expiresAt = $this->activeTrialExpiresAt()) {
            return 'Active Trial (expires ' . $expiresAt->format('M d, Y') . ')';
        }

        if ($this->hasExpiredTrial()) {
            return 'Expired Trial';
        }

        return 'Registered';
    }
}
