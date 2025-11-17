<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Main;
use App\Models\About;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Team;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create an admin user for testing
        $this->adminUser = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    /**
     * Test the homepage loads successfully
     */
    public function test_homepage_loads_successfully()
    {
        // Create sample data
        Main::factory()->create();
        Service::factory()->count(3)->create();
        Portfolio::factory()->count(3)->create();
        About::factory()->count(2)->create();
        Team::factory()->count(2)->create();

        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee('Portfolio');
    }

    /**
     * Test main section functionality
     */
    public function test_main_section_functionality()
    {
        $this->actingAs($this->adminUser);
        
        // Test main section creation
        $response = $this->post('/admin/main', [
            'title' => 'Test Portfolio',
            'sub_title' => 'A test portfolio website',
        ]);
        
        $response->assertRedirect(route('admin.main'));
        $this->assertDatabaseHas('mains', [
            'title' => 'Test Portfolio',
            'sub_title' => 'A test portfolio website',
        ]);
        
        // Test main section update
        $main = Main::first();
        $response = $this->put("/admin/main/update/{$main->id}", [
            'title' => 'Updated Portfolio',
            'sub_title' => 'An updated portfolio website',
        ]);
        
        $response->assertRedirect(route('admin.main'));
        $this->assertDatabaseHas('mains', [
            'title' => 'Updated Portfolio',
            'sub_title' => 'An updated portfolio website',
        ]);
    }

    /**
     * Test services CRUD operations
     */
    public function test_services_crud_operations()
    {
        $this->actingAs($this->adminUser);
        
        // Test service creation
        $response = $this->post('/admin/services/create', [
            'icon' => 'fas fa-code',
            'title' => 'Web Development',
            'description' => 'Professional web development services',
        ]);
        
        $response->assertRedirect('/admin/services/create');
        $this->assertDatabaseHas('services', [
            'title' => 'Web Development',
            'description' => 'Professional web development services',
        ]);
        
        // Test service update
        $service = Service::first();
        $response = $this->put("/admin/services/update/{$service->id}", [
            'icon' => 'fas fa-laptop',
            'title' => 'Updated Service',
            'description' => 'Updated service description',
        ]);
        
        $response->assertRedirect('/admin/services/list');
        $this->assertDatabaseHas('services', [
            'title' => 'Updated Service',
            'description' => 'Updated service description',
        ]);
        
        // Test service deletion
        $response = $this->delete("/admin/services/delete/{$service->id}");
        
        $response->assertRedirect('/admin/services/list');
        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }

    /**
     * Test portfolio CRUD operations
     */
    public function test_portfolio_crud_operations()
    {
        $this->actingAs($this->adminUser);
        
        // Test portfolio creation without images (nullable fields)
        $response = $this->post('/admin/portfolios/store', [
            'title' => 'Test Project',
            'sub_title' => 'A test project',
            'description' => 'This is a test project description',
            'client' => 'Test Client',
            'category' => 'Web Development',
        ]);
        
        $response->assertRedirect('/admin/portfolios/list');
        $this->assertDatabaseHas('portfolios', [
            'title' => 'Test Project',
            'client' => 'Test Client',
        ]);
        
        // Test portfolio update
        $portfolio = Portfolio::first();
        $response = $this->put("/admin/portfolios/update/{$portfolio->id}", [
            'title' => 'Updated Project',
            'sub_title' => 'An updated project',
            'description' => 'This is an updated project description',
            'client' => 'Updated Client',
            'category' => 'Mobile App',
        ]);
        
        $response->assertRedirect('/admin/portfolios/list');
        $this->assertDatabaseHas('portfolios', [
            'title' => 'Updated Project',
            'client' => 'Updated Client',
        ]);
        
        // Test portfolio deletion
        $response = $this->delete("/admin/portfolios/delete/{$portfolio->id}");
        
        $response->assertRedirect('/admin/portfolios/list');
        $this->assertDatabaseMissing('portfolios', [
            'id' => $portfolio->id,
        ]);
    }

    /**
     * Test about section CRUD operations
     */
    public function test_about_section_crud_operations()
    {
        $this->actingAs($this->adminUser);
        
        // Test about creation without image (nullable field)
        $response = $this->post('/admin/abouts/store', [
            'title' => 'Our Story',
            'sub_title' => 'Company history',
            'description' => 'This is our company story',
        ]);
        
        $response->assertRedirect('/admin/abouts/list');
        $this->assertDatabaseHas('abouts', [
            'title' => 'Our Story',
        ]);
        
        // Test about update
        $about = About::first();
        $response = $this->put("/admin/abouts/update/{$about->id}", [
            'title' => 'Our Updated Story',
            'sub_title' => 'Updated company history',
            'description' => 'This is our updated company story',
        ]);
        
        $response->assertRedirect('/admin/abouts/list');
        $this->assertDatabaseHas('abouts', [
            'title' => 'Our Updated Story',
        ]);
        
        // Test about deletion
        $response = $this->delete("/admin/abouts/delete/{$about->id}");
        
        $response->assertRedirect('/admin/abouts/list');
        $this->assertDatabaseMissing('abouts', [
            'id' => $about->id,
        ]);
    }

    /**
     * Test team member CRUD operations
     */
    public function test_team_member_crud_operations()
    {
        $this->actingAs($this->adminUser);
        
        // Test team member creation without image (nullable field)
        $response = $this->post('/admin/teams/store', [
            'title' => 'John Doe',
            'sub_title' => 'Lead Developer',
            'twitter' => 'https://twitter.com/johndoe',
            'facebook' => 'https://facebook.com/johndoe',
            'linkedin' => 'https://linkedin.com/in/johndoe',
        ]);
        
        $response->assertRedirect('/admin/teams/list');
        $this->assertDatabaseHas('teams', [
            'title' => 'John Doe',
        ]);
        
        // Test team member update
        $team = Team::first();
        $response = $this->put("/admin/teams/update/{$team->id}", [
            'title' => 'Jane Smith',
            'sub_title' => 'Senior Designer',
            'twitter' => 'https://twitter.com/janesmith',
            'facebook' => 'https://facebook.com/janesmith',
            'linkedin' => 'https://linkedin.com/in/janesmith',
        ]);
        
        $response->assertRedirect('/admin/teams/list');
        $this->assertDatabaseHas('teams', [
            'title' => 'Jane Smith',
        ]);
        
        // Test team member deletion
        $response = $this->delete("/admin/teams/delete/{$team->id}");
        
        $response->assertRedirect('/admin/teams/list');
        $this->assertDatabaseMissing('teams', [
            'id' => $team->id,
        ]);
    }

    /**
     * Test contact functionality
     */
    public function test_contact_functionality()
    {
        // Test contact form submission
        $response = $this->post('/admin/contacts/store', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '123-456-7890',
            'message' => 'This is a test message',
        ]);
        
        $response->assertRedirect(route('frontend.home', '#contact'));
        $this->assertDatabaseHas('contacts', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        
        // Test contact message deletion (admin only)
        $this->actingAs($this->adminUser);
        $contact = Contact::first();
        $response = $this->delete(route('admin.contacts.destroy', $contact));
        
        $response->assertRedirect('/admin/contacts/list');
        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);
    }

    /**
     * Test admin dashboard access
     */
    public function test_admin_dashboard_access()
    {
        // Test unauthorized access redirects to login
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
        
        // Test authorized access
        $this->actingAs($this->adminUser);
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    /**
     * Test authentication functionality
     */
    public function test_authentication_functionality()
    {
        // Test login
        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);
        
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        
        // Test logout
        $response = $this->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * Test validation errors
     */
    public function test_validation_errors()
    {
        $this->actingAs($this->adminUser);
        
        // Test main section validation
        $response = $this->post('/admin/main', [
            'title' => '', // Required field
            'sub_title' => '', // Required field
        ]);
        
        $response->assertSessionHasErrors(['title', 'sub_title']);
        
        // Test service validation
        $response = $this->post('/admin/services/create', [
            'title' => '', // Required field
        ]);
        
        $response->assertSessionHasErrors(['title']);
    }
}