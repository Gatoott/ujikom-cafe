<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
        ->components([
                TextInput::make('username')
                    ->label('Username')
                    ->unique('users', 'username')
                    ->placeholder('username')
                    ->requiredWith('password')
                    ->dehydrated(),

                TextInput::make('current_password')
                    ->label('Kata sandi lama')
                    ->password()
                    ->revealable()
                    ->requiredWith('password')
                    ->currentPassword()
                    ->dehydrated(false),

                TextInput::make('password')
                    ->label('Kata sandi baru')
                    ->password()
                    ->revealable()
                    ->dehydrated(fn ($state): bool => filled($state))
                    ->dehydrateStateUsing(fn ($state): string => Hash::make($state))
                    ->live()
                    ->same('password_confirmation'),

                TextInput::make('password_confirmation')
                    ->label('Konfirmasi kata sandi baru')
                    ->password()
                    ->revealable()
                    ->requiredWith('password')
                    ->dehydrated(false)
            ]);
    }

    protected function afterSave(): void
    {
        $this->form->fill([
            'username' => Auth::user()->username,
            'current_password' => null,
            'password' => null,
            'password_confirmation' => null,
        ]);
    }
}