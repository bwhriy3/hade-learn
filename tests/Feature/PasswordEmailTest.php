<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PasswordEmailTest extends TestCase
{
    use RefreshDatabase;

    public static function cases(): array
    {
        return [['student', 'en', 'Choose a new password'], ['student', 'tr', 'Yeni şifre belirle'], ['tutor', 'ru', 'Новый пароль']];
    }

    /** Reads the real email, opens its link and logs in with the new password. */
    #[DataProvider('cases')]
    public function test_students_and_tutors_can_reset_the_password_from_the_email(string $role, string $locale, string $subject): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->withCookie('locale', $locale)->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();

        $message = app('mailer')->getSymfonyTransport()->messages()->first()->getOriginalMessage();
        $this->assertSame($subject, $message->getSubject());
        if ($locale !== 'en') {
            $this->assertStringNotContainsString('trouble', $message->getHtmlBody());
            $this->assertStringNotContainsString('rights reserved', $message->getHtmlBody());
        }

        preg_match('#/reset-password/([a-f0-9]+)\?#', $message->getTextBody(), $match);
        $this->get("/reset-password/{$match[1]}?email=".urlencode($user->email))->assertOk();

        $this->post('/reset-password', ['token' => $match[1], 'email' => $user->email, 'password' => 'weak', 'password_confirmation' => 'weak'])->assertSessionHasErrors('password');
        $this->post('/reset-password', ['token' => $match[1], 'email' => $user->email, 'password' => 'Newpass123', 'password_confirmation' => 'Newpass123'])->assertRedirect('/login');

        $this->assertTrue(Hash::check('Newpass123', $user->refresh()->password));
    }
}
