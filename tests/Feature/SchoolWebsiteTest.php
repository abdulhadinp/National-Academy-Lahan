<?php

namespace Tests\Feature;

use App\Models\Achiever;
use App\Models\AdmissionApplication;
use App\Models\ContactInquiry;
use App\Models\SchoolNotice;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_load_successfully(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('National Academy, Lahan')
            ->assertSee('From the Chairman’s Desk')
            ->assertSee('Md. Mustafa Rahmani')
            ->assertSee('Education for all. Empowerment for life.')
            ->assertSee('/images/chairman.jpeg');
        $this->get('/about')->assertStatus(200)->assertSee('Institutional Milestones');
        $this->get('/academics')->assertStatus(200)->assertSee('Academics from Nursery to +2');
        $this->get('/academics?tab=plus2-science')->assertStatus(200)->assertSee('Science Stream');
        $this->get('/wall-of-fame')->assertStatus(200)->assertSee('Anjali Chaudhary');
        $this->get('/facilities')->assertStatus(200)->assertSee('Route A');
        $this->get('/notices')
            ->assertStatus(200)
            ->assertSee('School Notice Board')
            ->assertSee('Academic Calendar')
            ->assertSee('Baisakh–Ashadh 2083')
            ->assertSee('Mr. Shambhu Rai')
            ->assertSee('/images/academic-calendar-2083-baisakh-ashadh.jpeg')
            ->assertSee('SEE Results 2082')
            ->assertSee('Sujit Kumar Yadav')
            ->assertSee('3.93')
            ->assertSee('/images/see-results-2082-page-1.jpeg');
        $this->get('/contact')
            ->assertStatus(200)
            ->assertSee('Send an Inquiry')
            ->assertSee('033-565072')
            ->assertSee('nationalacademy64@gmail.com')
            ->assertSee('nationalacademylahan.com.np');
        $this->get('/apply')->assertStatus(200)->assertSee('Apply Online: Nursery to Class 12');
    }

    public function test_wall_of_fame_category_and_search_filters(): void
    {
        $this->get('/wall-of-fame?category=Engineering+%26+IT')
            ->assertStatus(200)
            ->assertSee('Rohan Yadav')
            ->assertDontSee('Anjali Chaudhary');

        $this->get('/wall-of-fame?q=Pulchowk')
            ->assertStatus(200)
            ->assertSee('Rohan Yadav');
    }

    public function test_notice_circular_download_works(): void
    {
        $notice = SchoolNotice::firstOrFail();

        $response = $this->get(route('notices.download', $notice));
        $response->assertStatus(200);
        $response->assertSee($notice->title, false);
    }

    public function test_contact_inquiry_submission_persists_to_database(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => 'Ram Prasad Mahato',
            'phone' => '9842812345',
            'email' => 'ram@example.com',
            'subject' => 'Admissions & Scholarship Inquiry',
            'message' => 'Please share Grade 11 Science entrance details.',
        ]);

        $response->assertRedirect(route('contact'));
        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'Ram Prasad Mahato',
            'phone' => '9842812345',
        ]);
    }

    public function test_online_admission_submission_and_confirmation_slip(): void
    {
        $response = $this->post(route('apply.submit'), [
            'student_name' => 'Aarohi Kumari Chaudhary',
            'dob_bs' => '2066-05-14',
            'dob_ad' => '2009-08-30',
            'gender' => 'Female',
            'applying_grade' => 'Class 11 (+2)',
            'stream' => 'Science',
            'previous_school' => 'Shree Pashupati Secondary School, Lahan',
            'last_score' => '3.90 GPA',
            'guardian_name' => 'Devendra Prasad Chaudhary',
            'guardian_relation' => 'Father',
            'mobile' => '9842855500',
            'address_ward' => 'Lahan Municipality, Ward 7, Siraha',
            'bus_required' => '1',
            'bus_route' => 'Route A: Lahan Bazar – Hospital Chowk – Padariya – Campus',
        ]);

        $app = AdmissionApplication::where('student_name', 'Aarohi Kumari Chaudhary')->firstOrFail();
        $response->assertRedirect(route('apply.confirmation', $app->reference_id));

        $this->get(route('apply.confirmation', $app->reference_id))
            ->assertStatus(200)
            ->assertSee($app->reference_id)
            ->assertSee('Aarohi Kumari Chaudhary');
    }

    public function test_admin_routes_require_authentication_and_support_crud(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $admin = User::where('email', 'admin@nationalacademylahan.edu.np')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Overview Stats');

        // Add achiever
        $this->actingAs($admin)->post(route('admin.achievers.store'), [
            'name' => 'Manisha Yadav',
            'achievement_title' => 'IOE Rank #07',
            'institution' => 'Pulchowk Campus, TU',
            'category' => 'Engineering & IT',
            'batch_year' => '2082 BS',
            'score_or_rank' => 'IOE Rank #07',
            'quote' => 'Great teachers.',
            'featured_on_home' => '1',
        ])->assertRedirect(route('admin.achievers'));

        $achiever = Achiever::where('name', 'Manisha Yadav')->firstOrFail();
        $this->assertTrue($achiever->featured_on_home);

        // Toggle featured
        $this->actingAs($admin)
            ->patch(route('admin.achievers.toggle-featured', $achiever))
            ->assertRedirect();
        $this->assertFalse($achiever->fresh()->featured_on_home);

        // Update application status & export CSV
        $app = AdmissionApplication::firstOrFail();
        $this->actingAs($admin)
            ->patch(route('admin.applications.status', $app), ['status' => 'Admitted'])
            ->assertRedirect();
        $this->assertSame('Admitted', $app->fresh()->status);

        $this->actingAs($admin)
            ->get(route('admin.applications.export'))
            ->assertStatus(200);

        // Publish & toggle notice
        $this->actingAs($admin)->post(route('admin.notices.store'), [
            'title' => 'Test Circular 2082',
            'category' => 'Admissions',
            'summary' => 'Short summary here.',
            'body' => 'Full body here.',
            'pinned_to_ticker' => '1',
        ])->assertRedirect(route('admin.notices'));

        $notice = SchoolNotice::where('title', 'Test Circular 2082')->firstOrFail();
        $this->assertTrue($notice->pinned_to_ticker);
    }
}
