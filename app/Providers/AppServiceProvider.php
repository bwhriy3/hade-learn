<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Used for registration, password change and password reset.
        Password::defaults(fn () => Password::min(8)->max(72)->mixedCase()->numbers());

        // The password email, in the language the visitor uses on the site.
        ResetPassword::toMailUsing(fn ($user, string $token) => (new MailMessage)
            ->subject(__('Choose a new password'))
            ->greeting(__('Hello, :name', ['name' => $user->name]))
            ->line(__('Someone asked for a new password for your HADE LEARN account.'))
            ->action(__('Choose a new password'), route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line(__('The link works for :count minutes. If you did not ask for it, you can ignore this email.', ['count' => config('auth.passwords.users.expire')]))
            ->salutation('HADE LEARN'));
    }
}
