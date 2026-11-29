<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Notifications\Notification;
use App\Models\User;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('role')
                    ->badge()
                    ->color(fn ($state) => match (strtolower($state)) {
                        'admin' => 'danger',
                        'student' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('enrollment_status_label')
                    ->label('Enrollment Status')
                    ->badge()
                    ->color(fn (User $record) => match (true) {
                        $record->isAdmin() => 'danger',
                        $record->hasLifetimeCourseAccess() || ($record->subscription_expires_at && $record->subscription_expires_at->isFuture()) => 'success',
                        $record->hasActiveTrial() => 'info',
                        $record->hasExpiredTrial() => 'warning',
                        default => 'gray',
                    }),
                \Filament\Tables\Columns\IconColumn::make('is_suspended')
                    ->boolean()
                    ->label('Suspended')
                    ->trueColor('danger')
                    ->falseColor('success'),
                TextColumn::make('subscription_expires_at')
                    ->label('Sub Expires')
                    ->date()
                    ->sortable()
                    ->color(fn (User $record) => $record->isPaid() ? 'success' : 'gray'),
                TextColumn::make('created_at')
                    ->label('Registered At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'student' => 'Student',
                        'admin' => 'Admin',
                    ]),
                \Filament\Tables\Filters\TernaryFilter::make('is_suspended')
                    ->label('Suspended Users'),
            ])
            ->actions([
                \Filament\Actions\ViewAction::make(),
                EditAction::make(),
                Action::make('edit_trial_expiry')
                    ->label('Edit Trial')
                    ->icon('heroicon-o-clock')
                    ->color('warning')
                    ->form([
                        Forms\Components\DateTimePicker::make('expires_at')
                            ->label('Course Trial Expires At')
                            ->helperText('Set a future/past date to extend or expire the trial, or leave empty for Lifetime Paid access.')
                            ->default(fn (User $record) => $record->englishEnrollment()?->expires_at),
                    ])
                    ->action(function (User $record, array $data) {
                        $course = \App\Models\Course::getEnglishCourse();
                        if (!$course) {
                            Notification::make()->title('No course found to update.')->danger()->send();
                            return;
                        }

                        $expiresAt = $data['expires_at'] ? \Carbon\Carbon::parse($data['expires_at']) : null;
                        $paymentStatus = $expiresAt === null ? 'paid' : 'trial';

                        $exists = \Illuminate\Support\Facades\DB::table('course_user')
                            ->where('user_id', $record->id)
                            ->where('course_id', $course->id)
                            ->exists();

                        if ($exists) {
                            $record->courses()->updateExistingPivot($course->id, [
                                'expires_at' => $expiresAt,
                                'payment_status' => $paymentStatus,
                            ]);
                        } else {
                            $record->courses()->attach($course->id, [
                                'starts_at' => now(),
                                'expires_at' => $expiresAt,
                                'payment_status' => $paymentStatus,
                            ]);
                        }

                        $msg = $expiresAt
                            ? 'Trial updated to expire on ' . $expiresAt->format('M d, Y H:i')
                            : 'Converted to Paid / Lifetime access!';
                        Notification::make()->title($msg)->success()->send();
                    }),
                Action::make('convert_to_paid')
                    ->label('Convert to Full Paid')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (User $record): bool => !$record->isAdmin() && !$record->hasLifetimeCourseAccess())
                    ->action(function (User $record) {
                        $record->convertEnrollmentToPaid();

                        Notification::make()
                            ->title('User converted to Paid / Lifetime access!')
                            ->success()
                            ->send();
                    }),
                Action::make('grant_subscription')
                    ->label('Grant Sub')
                    ->icon('heroicon-o-gift')
                    ->color('success')
                    ->form([
                        Forms\Components\Select::make('plan_id')
                            ->label('Select Plan')
                            ->options(\App\Models\Plan::where('is_active', true)->pluck('name', 'id'))
                            ->required(),
                    ])
                    ->action(function (User $record, array $data) {
                        $plan = \App\Models\Plan::find($data['plan_id']);
                        
                        // Logic to extend or start new
                        if ($record->subscription_expires_at && $record->subscription_expires_at->isFuture()) {
                             $newExpiry = $record->subscription_expires_at->addDays($plan->duration_days);
                        } else {
                             $newExpiry = now()->addDays($plan->duration_days);
                        }
                        
                        $record->update(['subscription_expires_at' => $newExpiry]);
                        
                        Notification::make()->title("Subscription Granted! Valid until " . $newExpiry->toFormattedDateString())->success()->send();
                    }),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
