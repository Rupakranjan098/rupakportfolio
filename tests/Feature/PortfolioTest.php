<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\SkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            CategorySeeder::class,
            ProjectSeeder::class,
            ServiceSeeder::class,
            SkillSeeder::class,
            SettingSeeder::class,
        ]);
    }

    public function test_public_pages_load_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Rupak');
        $this->get('/services')->assertStatus(200)->assertSee('UX/UI Design');
        $this->get('/skills')->assertStatus(200)->assertSee('Laravel');
        $this->get('/projects')->assertStatus(200)->assertSee('Library Management System');
        $this->get('/projects/library-management-system')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/sitemap.xml')->assertStatus(200)->assertHeader('Content-Type', 'application/xml');
    }

    public function test_contact_form_validates_and_saves_message(): void
    {
        $this->post('/contact', [
            'name' => 'Test Client',
            'email' => 'client@example.com',
            'subject' => 'Project Inquiry',
            'message' => 'Hello, I would like to discuss a Laravel project.',
            'website' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'email' => 'client@example.com',
            'subject' => 'Project Inquiry',
        ]);
    }

    public function test_contact_honeypot_blocks_spam(): void
    {
        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Spam message content here.',
            'website' => 'https://spam.example.com',
        ])->assertSessionHasErrors('website');
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/dashboard')->assertStatus(200);
    }
}
