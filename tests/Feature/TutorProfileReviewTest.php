<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TutorProfileReviewTest extends TestCase
{
    use RefreshDatabase;

    public static function statuses(): array
    {
        return [['rejected'], ['approved'], ['pending']];
    }

    #[DataProvider('statuses')]
    public function test_editing_a_profile_sends_it_back_to_the_admin(string $status): void
    {
        $city = City::create(['name' => 'Test City', 'is_active' => true]);
        $subject = Subject::create(['name' => 'Test Subject', 'is_active' => true]);
        $tutor = User::factory()->create(['role' => 'tutor']);

        $profile = TutorProfile::create([
            'user_id' => $tutor->id,
            'city_id' => $city->id,
            'tutor_type' => 'graduate',
            'bio' => 'Old bio',
            'hourly_price' => 300,
            'status' => $status,
            'rejection_reason' => $status === 'rejected' ? 'Bio is too short' : null,
        ]);

        $this->actingAs($tutor)->put(route('tutor.profile.update'), [
            'city_id' => $city->id,
            'phone' => '+90 533 000 00 00',
            'tutor_type' => 'graduate',
            'bio' => 'New bio',
            'hourly_price' => 350,
            'subjects' => [$subject->id],
            'is_active' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect(route('tutor.profile.edit'));

        $profile->refresh();
        $this->assertSame('New bio', $profile->bio);
        $this->assertSame('pending', $profile->status);
        $this->assertNull($profile->rejection_reason);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.tutor-approvals.index'))
            ->assertOk()->assertSee($tutor->name);
    }
}
