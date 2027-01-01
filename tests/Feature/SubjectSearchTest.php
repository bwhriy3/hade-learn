<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Subject;
use App\Models\TutorProfile;
use App\Models\User;
use App\Support\SubjectFinder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SubjectSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['Mathematics', 'Physics', 'Chemistry', 'English', 'Turkish', 'Biology'] as $name) {
            Subject::create(['name' => $name, 'is_active' => true]);
        }
    }

    public static function texts(): array
    {
        return array_map(fn ($row) => [$row[0], $row[1]], [
            ['math', 'Mathematics'], ['Maths', 'Mathematics'], ['MATEMATİK', 'Mathematics'], ['matematik', 'Mathematics'],
            ['математика', 'Mathematics'], ['mat', 'Mathematics'], ['matamatik', 'Mathematics'], ['mathmatics', 'Mathematics'],
            ['geometri', 'Mathematics'], ['matematik hocası', 'Mathematics'], ['math tutor in Kyrenia', 'Mathematics'],
            ['fizik', 'Physics'], ['physics', 'Physics'], ['физика', 'Physics'], ['kimya', 'Chemistry'], ['химия', 'Chemistry'],
            ['ingilizce', 'English'], ['İNGİLİZCE', 'English'], ['english', 'English'], ['английский', 'English'],
            ['türkçe', 'Turkish'], ['turkce', 'Turkish'], ['biyoloji', 'Biology'], ['биология', 'Biology'],
            ['math physics', 'Mathematics,Physics'],
            ['tarih', ''], ['history', ''], ['guitar', ''], ['язык', ''], ['x', ''], ['%', ''], ['???', ''],
        ]);
    }

    #[DataProvider('texts')]
    public function test_a_typed_text_finds_the_right_subject(string $text, string $expected): void
    {
        $this->assertSame($expected, SubjectFinder::find($text)->pluck('name')->sort()->join(','));
    }

    private function tutor(string $name, string $city, string $subject): void
    {
        $profile = TutorProfile::create([
            'user_id' => User::factory()->create(['role' => 'tutor', 'name' => $name])->id,
            'city_id' => City::firstOrCreate(['name' => $city], ['is_active' => true])->id,
            'tutor_type' => 'graduate', 'bio' => 'Bio', 'hourly_price' => 300, 'status' => 'approved', 'is_active' => true,
        ]);
        $profile->subjects()->attach(Subject::firstWhere('name', $subject)->id, ['level' => 'primary']);
    }

    public function test_search_page_uses_the_typed_subject_in_every_site_language(): void
    {
        $this->tutor('Math Person', 'Kyrenia', 'Mathematics');
        $this->tutor('Physics Person', 'Kyrenia', 'Physics');

        foreach (['en', 'tr', 'ru'] as $locale) {
            foreach (['math', 'matematik', 'математика'] as $text) {
                $this->withCookie('locale', $locale)->get('/search?subject='.urlencode($text))
                    ->assertOk()->assertSee('Math Person')->assertDontSee('Physics Person');
            }
        }

        $this->withCookie('locale', 'en')->get('/search?subject=guitar')->assertDontSee('Math Person')->assertSee('We could not find a subject');
        $this->get('/search?subject=')->assertSee('Math Person')->assertSee('Physics Person');
    }

    public function test_city_links_in_the_footer_open_the_tutors_of_that_city(): void
    {
        $this->tutor('Kyrenia Person', 'Kyrenia', 'Mathematics');
        $this->tutor('Nicosia Person', 'Nicosia', 'Mathematics');
        $empty = City::create(['name' => 'Lefke', 'is_active' => true]);
        $url = route('search.index', ['city_id' => City::firstWhere('name', 'Kyrenia')->id]);

        $this->get('/')->assertSee($url);
        $this->get($url)->assertSee('Kyrenia Person')->assertDontSee('Nicosia Person');
        $this->get('/search?city_id='.$empty->id)->assertSee('There is no suitable tutor in this city yet')->assertSee('Kyrenia Person');
    }
}
