<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_gets_a_separate_navigation_and_protected_project_index(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $response = $this->actingAs($admin)
            ->get(route('admin.projects.index'))
            ->assertOk()
            ->assertSee('Projects')
            ->assertSee(route('admin.projects.index'))
            ->assertSee('Education')
            ->assertSee('Experience')
            ->assertSee('Messages')
            ->assertSee('View Public Website')
            ->assertSee(route('home'))
            ->assertSee('Logout')
            ->assertSee('href="'.route('projects.create').'"', false)
            ->assertSee('href="'.route('projects.trash').'"', false)
            ->assertSee('action="'.route('logout').'"', false);

        $content = $response->getContent();

        foreach (['Projects', 'Education', 'Experience'] as $label) {
            $this->assertSame(2, preg_match_all('/>\s*'.preg_quote($label, '/').'\s*<\/a>/', $content));
        }

        foreach (['admin.educations.index', 'admin.experiences.index', 'admin.contacts.index'] as $routeName) {
            $this->assertSame(2, substr_count($content, 'href="'.route($routeName).'"'));
        }

        $this->assertGreaterThanOrEqual(
            2,
            substr_count($content, 'href="'.route('admin.projects.index').'"')
        );
        $this->assertSame(3, substr_count($content, 'href="'.route('home').'"'));
        $this->assertSame(2, substr_count($content, 'View Public Website'));
        $this->assertStringNotContainsString('href="'.route('about').'"', $content);
        $this->assertStringNotContainsString('href="'.route('education').'"', $content);
        $this->assertStringNotContainsString('href="'.route('experience').'"', $content);
    }

    public function test_guests_and_non_admin_users_keep_public_navigation_without_admin_access(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('about'))
            ->assertSee(route('education'))
            ->assertSee(route('experience'))
            ->assertSee(route('projects.index'))
            ->assertDontSee('Messages')
            ->assertDontSee('View Public Website')
            ->assertDontSee(route('admin.projects.index'))
            ->assertDontSee(route('admin.educations.index'))
            ->assertDontSee(route('admin.experiences.index'));

        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('projects.index'))
            ->assertDontSee('Messages')
            ->assertDontSee(route('admin.projects.index'))
            ->assertDontSee(route('admin.educations.index'))
            ->assertDontSee(route('admin.experiences.index'));

        $this->get(route('admin.projects.index'))->assertForbidden();
        auth()->logout();
        $this->get(route('admin.projects.index'))->assertRedirect(route('login'));
    }
}
