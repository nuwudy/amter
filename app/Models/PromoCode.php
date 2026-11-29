<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'trial_days',
        'max_uses',
        'uses_count',
        'expires_at',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'trial_days' => 'integer',
        'max_uses' => 'integer',
        'uses_count' => 'integer',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (PromoCode $promoCode) {
            $promoCode->code = strtoupper(trim((string) $promoCode->code));
        });
    }

    public static function findValidByCode(?string $rawCode): ?self
    {
        $normalized = strtoupper(trim((string) $rawCode));
        if ($normalized === '') {
            return null;
        }

        $promo = static::where('code', $normalized)->first();

        return $promo && $promo->isValid() ? $promo : null;
    }

    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->max_uses !== null && $this->uses_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function redeemForUser(User $user): bool
    {
        if (!$this->isValid()) {
            return false;
        }

        return DB::transaction(function () use ($user) {
            $granted = $user->grantEnglishTrial($this->trial_days);

            if ($granted) {
                $this->increment('uses_count');
            }

            return $granted;
        });
    }
}
