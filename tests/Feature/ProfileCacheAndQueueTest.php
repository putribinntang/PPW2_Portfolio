<?php

namespace Tests\Feature;

use App\Jobs\RefreshProfileCaches;
use App\Models\Education;
use App\Models\Experience;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class ProfileCacheAndQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_profile_entries_with_cache_invalidation(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);

        $this->get(route('experience'))->assertOk()->assertSee('Generation Girl Yogyakarta');
        $this->assertTrue(Cache::has(Experience::CACHE_KEY));

        $this->post(route('admin.experiences.store'), [
            'role' => 'Developer',
            'organization' => 'Example Co',
            'description' => 'Built web applications.',
            'start_date' => '2024-01-01',
            'end_date' => '',
        ])->assertRedirect(route('admin.experiences.index'));

        $experience = Experience::where('organization', 'Example Co')->firstOrFail();
        $this->assertFalse(Cache::has(Experience::CACHE_KEY));
        $this->get(route('experience'))->assertOk()->assertSee('Example Co');
        $this->assertTrue(Cache::has(Experience::CACHE_KEY));

        $this->put(route('admin.experiences.update', $experience), [
            'role' => 'Senior Developer',
            'organization' => 'Example Co',
            'description' => 'Built more web applications.',
            'start_date' => '2024-01-01',
            'end_date' => '',
        ])->assertRedirect(route('admin.experiences.index'));
        $this->assertFalse(Cache::has(Experience::CACHE_KEY));
        $this->get(route('experience'))->assertSee('Senior Developer');

        $this->get(route('education'))->assertOk()->assertSee('Universitas Gadjah Mada');
        $this->post(route('admin.educations.store'), [
            'institution' => 'Test University',
            'degree' => 'Computer Science',
            'description' => 'Studied software engineering.',
            'start_date' => '2020-01-01',
            'end_date' => '2024-01-01',
        ])->assertRedirect(route('admin.educations.index'));
        $this->assertFalse(Cache::has(Education::CACHE_KEY));
        $this->get(route('education'))->assertSee('Test University');

        $education = Education::where('institution', 'Test University')->firstOrFail();
        $this->put(route('admin.educations.update', $education), [
            'institution' => 'Test University',
            'degree' => 'Software Engineering',
            'description' => 'Studied software engineering.',
            'start_date' => '2020-01-01',
            'end_date' => '2024-01-01',
        ])->assertRedirect(route('admin.educations.index'));
        $this->assertFalse(Cache::has(Education::CACHE_KEY));
        $this->get(route('education'))->assertSee('Software Engineering');

        $this->post(route('admin.cache.clear'))->assertRedirect(route('dashboard'));
        $this->assertFalse(Cache::has(Experience::CACHE_KEY));
        $this->assertFalse(Cache::has(Education::CACHE_KEY));

        $this->delete(route('admin.experiences.destroy', $experience))->assertRedirect(route('admin.experiences.index'));
        $this->assertFalse(Cache::has(Experience::CACHE_KEY));
        $this->delete(route('admin.educations.destroy', $education))
            ->assertRedirect(route('admin.educations.index'));
        $this->assertFalse(Cache::has(Education::CACHE_KEY));
    }

    public function test_queue_job_refreshes_caches_logs_failure_and_dashboard_shows_job_counts(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);

        (new RefreshProfileCaches())->handle();
        $this->assertTrue(Cache::has(Experience::CACHE_KEY));
        $this->assertTrue(Cache::has(Education::CACHE_KEY));

        Log::shouldReceive('error')
            ->once()
            ->with('Profile cache refresh job failed.', ['exception' => 'queue failure']);
        (new RefreshProfileCaches())->failed(new RuntimeException('queue failure'));

        Queue::fake();
        $this->post(route('admin.cache.refresh'))->assertRedirect(route('dashboard'));
        Queue::assertPushed(RefreshProfileCaches::class);

        DB::table('jobs')->insert([
            'queue' => 'default',
            'payload' => '{}',
            'attempts' => 0,
            'available_at' => time(),
            'created_at' => time(),
        ]);
        DB::table('failed_jobs')->insert([
            'uuid' => 'failed-job-test',
            'connection' => 'database',
            'queue' => 'default',
            'payload' => '{}',
            'exception' => 'queue failure',
        ]);

        $dashboard = $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pending Jobs')
            ->assertSee('Failed Jobs')
            ->assertSee('Experiences cache:')
            ->assertSee('Educations cache:')
            ->assertSee('Active');
        $dashboard->assertViewHas('pendingJobs', 1)->assertViewHas('failedJobs', 1);

        $this->post(route('admin.cache.clear'))->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertSee('Empty');
    }

    public function test_profile_management_and_cache_actions_are_admin_only(): void
    {
        $this->get(route('admin.experiences.index'))->assertRedirect(route('login'));
        $this->post(route('admin.cache.clear'))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('admin.educations.index'))
            ->assertForbidden();
    }
}
