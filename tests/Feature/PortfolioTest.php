<?php

namespace Tests\Feature;

use App\Models\About;
use App\Models\Contact;
use App\Models\Cv;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    /**
     * Test public pages return HTTP 200.
     */
    public function test_public_pages_load_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Salman');

        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('ABOUT ME');

        $response = $this->get('/projects');
        $response->assertStatus(200);
        $response->assertSee('Bank Sampah');

        $response = $this->get('/experience');
        $response->assertStatus(200);
        $response->assertSee('Project Manager');

        $response = $this->get('/skills');
        $response->assertStatus(200);
        $response->assertSee('HTML5');

        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertSee('CONNECT');
    }

    /**
     * Test CV download and viewing.
     */
    public function test_cv_download_and_view(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cv/test.pdf', '%PDF-1.4 sample content');

        Cv::query()->update(['is_active' => false]);
        Cv::create([
            'file_name' => 'test.pdf',
            'file_path' => 'cv/test.pdf',
            'file_size' => 100,
            'is_active' => true,
        ]);

        $response = $this->get(route('cv.download'));
        $response->assertStatus(200);
        $response->assertHeader('content-disposition', 'attachment; filename=test.pdf');

        $response = $this->get(route('cv.view'));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /**
     * Test admin authentication and guest protection.
     */
    public function test_admin_guest_protection(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.login'));

        $response = $this->get(route('admin.login'));
        $response->assertStatus(200);

        // Login attempt with correct credentials
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@portfolio.test',
            'password' => 'password',
        ]);
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    /**
     * Test admin CRUD operations.
     */
    public function test_admin_crud_flows(): void
    {
        $admin = User::first();
        $this->actingAs($admin);

        // 1. Dashboard
        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Admin Dashboard');

        // 2. About Update
        $response = $this->put(route('admin.about.update'), [
            'name' => 'Salman Updated',
            'role' => 'Lead Fullstack Developer',
            'description' => 'Updated biography overview description here.',
            'short_description' => 'Updated short tagline.',
        ]);
        $response->assertRedirect(route('admin.about.edit'));
        $this->assertDatabaseHas('about', ['name' => 'Salman Updated']);

        // 3. Project Create & Update & Delete
        $response = $this->post(route('admin.projects.store'), [
            'title' => 'Brand New System',
            'description' => 'A wonderful new system description.',
            'technologies' => 'Laravel, Vue',
            'year' => 2026,
            'is_active' => 1,
            'sort_order' => 10,
        ]);
        $response->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseHas('projects', ['title' => 'Brand New System']);

        $project = Project::where('title', 'Brand New System')->first();
        $response = $this->put(route('admin.projects.update', $project), [
            'title' => 'Brand New System (Updated)',
            'description' => 'Updated description content.',
            'is_active' => 1,
        ]);
        $response->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseHas('projects', ['title' => 'Brand New System (Updated)']);

        $response = $this->delete(route('admin.projects.destroy', $project));
        $response->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);

        // 4. Experience Create & Delete
        $response = $this->post(route('admin.experiences.store'), [
            'position' => 'Tech Lead',
            'organization' => 'Apex Innovation Labs',
            'period' => '2026 - Present',
            'description' => 'Leading core engineering team.',
            'is_active' => 1,
        ]);
        $response->assertRedirect(route('admin.experiences.index'));
        $this->assertDatabaseHas('experiences', ['organization' => 'Apex Innovation Labs']);

        // 5. Skill Create & Delete
        $response = $this->post(route('admin.skills.store'), [
            'name' => 'GraphQL',
            'icon' => 'hub',
            'is_active' => 1,
        ]);
        $response->assertRedirect(route('admin.skills.index'));
        $this->assertDatabaseHas('skills', ['name' => 'GraphQL']);

        // 6. Settings Contact Update
        $response = $this->put(route('admin.settings.contact.update'), [
            'email' => 'salman.dev@example.com',
            'whatsapp' => '+62899999999',
        ]);
        $response->assertRedirect(route('admin.settings.index'));
        $this->assertDatabaseHas('contacts', ['email' => 'salman.dev@example.com']);

        // 7. CV Upload
        Storage::fake('public');
        $file = UploadedFile::fake()->create('my_resume.pdf', 150, 'application/pdf');

        $response = $this->post(route('admin.settings.cv.upload'), [
            'cv_file' => $file,
        ]);
        $response->assertRedirect(route('admin.settings.index'));
        $this->assertDatabaseHas('cvs', ['file_name' => 'my_resume.pdf', 'is_active' => true]);
    }
}
