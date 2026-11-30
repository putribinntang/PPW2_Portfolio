<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\Experience;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileEntriesNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_profile_pages_remain_available_without_admin_links(): void
    {
        $this->get(route('education'))
            ->assertOk()
            ->assertSee('Universitas Gadjah Mada')
            ->assertDontSee(route('admin.educations.index'));

        $this->get(route('experience'))
            ->assertOk()
            ->assertSee('Generation Girl Yogyakarta')
            ->assertDontSee(route('admin.experiences.index'));
    }

    public function test_admin_navigation_and_crud_pages_are_separate_for_both_modules(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);

        $education = Education::firstOrFail();
        $experience = Experience::firstOrFail();

        $this->get(route('admin.educations.index'))
            ->assertOk()
            ->assertSee('Manage Education')
            ->assertSee(route('admin.educations.create'));
        $this->get(route('admin.educations.create'))
            ->assertOk()
            ->assertSee('Add Education')
            ->assertSee(route('admin.educations.store'));
        $this->get(route('admin.educations.edit', $education))
            ->assertOk()
            ->assertSee('Edit Education')
            ->assertSee('value="2025-01-01"', false);

        $this->get(route('admin.experiences.index'))
            ->assertOk()
            ->assertSee('Manage Experience')
            ->assertSee(route('admin.experiences.create'));
        $this->get(route('admin.experiences.create'))
            ->assertOk()
            ->assertSee('Add Experience')
            ->assertSee(route('admin.experiences.store'));
        $this->get(route('admin.experiences.edit', $experience))
            ->assertOk()
            ->assertSee('Edit Experience')
            ->assertSee('Marketing & Design');
    }

    public function test_invalid_education_and_experience_entries_show_validation_errors(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);

        $this->post(route('admin.educations.store'), [])
            ->assertSessionHasErrors(['institution', 'degree', 'description']);
        $this->post(route('admin.experiences.store'), [])
            ->assertSessionHasErrors(['role', 'organization', 'description']);
    }

    public function test_non_admin_cannot_open_profile_management_pages(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.experiences.index'))
            ->assertForbidden();

        $this->get(route('admin.educations.create'))->assertForbidden();
    }
}
