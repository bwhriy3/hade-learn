<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationRulesTest extends TestCase
{
    use RefreshDatabase;

    private function register(array $data = [])
    {
        $city = City::firstOrCreate(['name' => 'Kyrenia']);

        return $this->post('/register', $data + [
            'name' => 'Test User',
            'email' => 'new@example.com',
            'password' => 'Password1',
            'password_confirmation' => 'Password1',
            'role' => 'tutor',
            'city_id' => $city->id,
            'phone' => '0533 123 45 67',
        ]);
    }

    public static function weakPasswords(): array
    {
        return [['Pass1'], ['password1'], ['PASSWORD1'], ['Password']];
    }

    #[DataProvider('weakPasswords')]
    public function test_weak_passwords_are_rejected(string $password): void
    {
        $this->register(['password' => $password, 'password_confirmation' => $password])->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_an_email_can_be_registered_only_once_in_any_letter_case(): void
    {
        User::factory()->create(['email' => 'new@example.com']);

        $this->register(['email' => 'NEW@Example.com'])->assertSessionHasErrors('email');
        $this->assertSame(1, User::count());
    }

    public static function samePhone(): array
    {
        return [['0533 123 45 67'], ['05331234567'], ['+90 (533) 123-45-67'], ['00905331234567'], ['533 123 45 67'], ['+90 0533 123 45 67']];
    }

    #[DataProvider('samePhone')]
    public function test_a_phone_number_can_be_used_only_once_in_any_format(string $phone): void
    {
        User::factory()->create(['phone' => '+905331234567']);

        $this->register(['phone' => $phone])->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public static function badPhones(): array
    {
        return [['123'], ['abcdefg'], ['0533 123 45'], ['0533 123 45 678'], ['-------'], ['']];
    }

    #[DataProvider('badPhones')]
    public function test_invalid_phone_numbers_are_rejected_for_tutors(string $phone): void
    {
        $this->register(['phone' => $phone])->assertSessionHasErrors('phone');
    }

    public function test_valid_registration_stores_one_phone_format_and_foreign_numbers_work(): void
    {
        $this->register()->assertSessionHasNoErrors();
        $this->assertSame('+905331234567', User::first()->phone);
        $this->assertSame('+90 533 123 45 67', PhoneNumber::format(User::first()->phone));
        $this->assertMatchesRegularExpression(PhoneNumber::PATTERN, PhoneNumber::normalize('+7 912 345-67-89'));
    }

    public function test_students_may_leave_the_phone_empty(): void
    {
        $this->register(['role' => 'student', 'phone' => ''])->assertSessionHasNoErrors();
        auth()->logout();
        $this->register(['role' => 'student', 'phone' => '', 'email' => 'second@example.com'])->assertSessionHasNoErrors();
        $this->assertSame(2, User::whereNull('phone')->count());
    }

    public function test_the_profile_page_uses_the_same_rules(): void
    {
        User::factory()->create(['phone' => '+905331234567']);
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)->patch('/profile', ['name' => '12345', 'email' => 'a@b', 'phone' => '0533 123 45 67'])
            ->assertSessionHasErrors(['name', 'email', 'phone']);
    }

    public function test_login_ignores_letter_case_in_the_email(): void
    {
        $user = User::factory()->create(['email' => 'someone@example.com']);

        $this->post('/login', ['email' => 'Someone@Example.com', 'password' => 'password']);
        $this->assertAuthenticatedAs($user);
    }
}
