<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\Course;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('convert_to_paid')
                ->label('Convert to Full Paid')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (): bool => !$this->record->isAdmin() && !$this->record->hasLifetimeCourseAccess())
                ->action(function () {
                    $this->record->convertEnrollmentToPaid();

                    Notification::make()
                        ->title('User converted to Paid / Lifetime access!')
                        ->success()
                        ->send();

                    $this->redirect(static::getUrl(['record' => $this->record]));
                }),
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $rawState = $this->form->getRawState();
        if (!array_key_exists('course_trial_expires_at', $rawState)) {
            return;
        }

        $course = Course::getEnglishCourse();
        if (!$course) {
            return;
        }

        $expiresAt = filled($rawState['course_trial_expires_at'])
            ? Carbon::parse($rawState['course_trial_expires_at'])
            : null;

        $exists = DB::table('course_user')
            ->where('user_id', $this->record->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($exists) {
            $this->record->courses()->updateExistingPivot($course->id, [
                'expires_at' => $expiresAt,
                'payment_status' => $expiresAt === null ? 'paid' : 'trial',
            ]);
        } elseif ($expiresAt !== null) {
            $this->record->courses()->attach($course->id, [
                'starts_at' => now(),
                'expires_at' => $expiresAt,
                'payment_status' => 'trial',
            ]);
        }
    }
}
