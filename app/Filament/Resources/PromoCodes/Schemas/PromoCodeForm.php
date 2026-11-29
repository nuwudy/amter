<?php

namespace App\Filament\Resources\PromoCodes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PromoCodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Promo Code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(50)
                    ->placeholder('e.g. VIP7 or INSTA7')
                    ->helperText('Automatically saved in UPPERCASE. Students enter this during registration.'),
                TextInput::make('trial_days')
                    ->label('Free Trial Days')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->maxValue(365)
                    ->default(7)
                    ->helperText('Number of free full-access days granted when a student registers with this code.'),
                TextInput::make('max_uses')
                    ->label('Max Uses (Optional)')
                    ->numeric()
                    ->minValue(1)
                    ->nullable()
                    ->helperText('Leave blank for unlimited redemptions.'),
                DateTimePicker::make('expires_at')
                    ->label('Code Expires At (Optional)')
                    ->nullable()
                    ->helperText('Optional deadline after which this promo code can no longer be redeemed.'),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
                TextInput::make('notes')
                    ->label('Campaign Notes (Optional)')
                    ->maxLength(255)
                    ->placeholder('e.g. Instagram Reel Nov'),
            ]);
    }
}
