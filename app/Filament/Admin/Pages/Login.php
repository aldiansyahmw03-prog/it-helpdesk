<?php

namespace App\Filament\Admin\Pages;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Actions\Action;

class Login extends BaseLogin
{
    protected string $view = 'filament.admin.pages.login';

    protected function getAuthenticateFormAction(): Action
    {
        return Action::make('authenticate')
            ->label('Masuk')
            ->submit('authenticate');
    }
    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('username')
            ->label('Username')
            ->required()
            ->autocomplete('username')
            ->autofocus();
    }

    protected function getCredentialsFromFormData(#[\SensitiveParameter] array $data): array
    {
        return [
            'username' => trim($data['username']),
            'password' => $data['password'],
        ];
    }
}
