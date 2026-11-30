<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_publish_and_update_project_relations_and_thumbnail(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin();
        $laravel = Technology::create(['name' => 'Laravel']);
        $php = Technology::create(['name' => 'PHP']);
        $this->actingAs($admin);

        $this->post(route('projects.store'), [
            'title' => 'Draft Project',
            'description' => 'A description for the draft project.',
            'technologies' => [$laravel->id, $php->id],
            'project_date' => '2026-01-15',
            'status' => 'draft',
            'thumbnail' => $this->pngUpload('draft.png'),
        ])->assertRedirect(route('projects.index'));

        $project = Project::where('title', 'Draft Project')->firstOrFail();
        $this->assertSame('draft', $project->status);
        $this->assertSame('2026-01-15', $project->project_date->toDateString());
        $this->assertEqualsCanonicalizing(
            [$laravel->id, $php->id],
            $project->technologies()->pluck('technologies.id')->all()
        );
        Storage::disk('public')->assertExists($project->thumbnail);

        auth()->logout();
        $this->get(route('projects.index'))->assertDontSee('Draft Project');
        $this->get(route('projects.show', $project))->assertNotFound();
        $this->actingAs($admin);

        $editResponse = $this->get(route('projects.edit', $project))
            ->assertOk()
            ->assertSee('value="draft" selected', false)
            ->assertSee('value="2026-01-15"', false);
        $this->assertMatchesRegularExpression(
            '/<option value="'.$laravel->id.'"\\s+selected>/',
            $editResponse->getContent()
        );
        $this->assertMatchesRegularExpression(
            '/<option value="'.$php->id.'"\\s+selected>/',
            $editResponse->getContent()
        );

        $oldThumbnail = $project->thumbnail;
        $this->put(route('projects.update', $project), [
            'title' => 'Published Project',
            'description' => 'A description for the published project.',
            'technologies' => [$php->id],
            'project_date' => '2026-02-20',
            'status' => 'published',
            'thumbnail' => $this->pngUpload('published.png'),
        ])->assertRedirect(route('projects.show', $project));

        $project->refresh();
        $this->assertSame('published', $project->status);
        $this->assertSame('2026-02-20', $project->project_date->toDateString());
        $this->assertEquals([$php->id], $project->technologies()->pluck('technologies.id')->all());
        Storage::disk('public')->assertMissing($oldThumbnail);
        Storage::disk('public')->assertExists($project->thumbnail);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Published Project')
            ->assertSeeInOrder([
                '<h2>Published Project</h2>',
                '<div class="project-technologies">',
                '<span>PHP</span>',
            ], false)
            ->assertDontSee('<span>Laravel</span>', false);
        $this->get(route('projects.show', $project))->assertOk()->assertSee('PHP');

        $thumbnail = $project->thumbnail;
        $this->put(route('projects.update', $project), [
            'title' => $project->title,
            'description' => $project->description,
            'technologies' => [$php->id],
            'project_date' => $project->project_date->toDateString(),
            'status' => 'published',
        ])->assertRedirect(route('projects.show', $project));
        $this->assertSame($thumbnail, $project->fresh()->thumbnail);
        Storage::disk('public')->assertExists($thumbnail);

        $this->from(route('projects.edit', $project))
            ->put(route('projects.update', $project), [
                'title' => $project->title,
                'description' => $project->description,
                'technologies' => [$php->id],
                'project_date' => $project->project_date->toDateString(),
                'status' => 'published',
                'thumbnail' => $this->pngUpload('too-small.png', 100, 100),
            ])
            ->assertRedirect(route('projects.edit', $project))
            ->assertSessionHasErrors('thumbnail');
        Storage::disk('public')->assertExists($thumbnail);
    }

    public function test_public_project_filter_and_sort_use_published_projects_and_pivot_technologies(): void
    {
        $laravel = Technology::create(['name' => 'Laravel']);
        $react = Technology::create(['name' => 'React']);
        $oldest = $this->createProject('Old Laravel Project', 'published', '2024-01-01', [$laravel->id]);
        $newest = $this->createProject('New Laravel Project', 'published', '2026-01-01', [$laravel->id]);
        $this->createProject('React Project', 'published', '2025-01-01', [$react->id]);
        $this->createProject('Undated Laravel Project', 'published', null, [$laravel->id]);
        $this->createProject('Draft Laravel Project', 'draft', '2027-01-01', [$laravel->id]);

        $this->get(route('projects.index', ['technology' => $laravel->id, 'sort' => 'oldest']))
            ->assertOk()
            ->assertSeeInOrder([
                $oldest->title,
                $newest->title,
                'Undated Laravel Project',
            ])
            ->assertDontSee('React Project')
            ->assertDontSee('Draft Laravel Project');

        $this->get(route('projects.index', ['technology' => $laravel->id, 'sort' => 'newest']))
            ->assertSeeInOrder([
                $newest->title,
                $oldest->title,
                'Undated Laravel Project',
            ]);
    }

    public function test_public_search_and_pagination_keep_applied_filters(): void
    {
        $technology = Technology::create(['name' => 'Laravel']);
        $projects = [];

        for ($index = 0; $index < 6; $index++) {
            $projects[] = $this->createProject(
                'Portfolio Search Project '.$index,
                'published',
                sprintf('202%d-01-01', $index),
                [$technology->id]
            );
        }

        $filters = [
            'search' => 'Portfolio Search',
            'technology' => $technology->id,
            'sort' => 'oldest',
            'per_page' => 5,
        ];

        $this->get(route('projects.index', $filters))
            ->assertOk()
            ->assertSee('6 projects found')
            ->assertSee(route('projects.index', $filters + ['page' => 2]));

        $this->get(route('projects.index', $filters + ['page' => 2]))
            ->assertOk()
            ->assertSee($projects[5]->title)
            ->assertDontSee($projects[0]->title)
            ->assertSee('6 projects found');
    }

    public function test_public_users_see_no_admin_controls_and_drafts_are_hidden_from_direct_detail(): void
    {
        $project = $this->createProject('Published Public Project', 'published');
        $draft = $this->createProject('Private Draft Project', 'draft');

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee($project->title)
            ->assertDontSee('Add Project')
            ->assertDontSee('Trash');

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertDontSee('Edit Project')
            ->assertDontSee('Delete Project')
            ->assertDontSee('Upload Gallery')
            ->assertSee('Project gallery')
            ->assertSee('Belum ada gambar di galeri project ini.')
            ->assertDontSee('More visuals')
            ->assertDontSee('0 / 10 images');
        $this->get(route('projects.show', $draft))->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get(route('projects.show', $project))
            ->assertOk()
            ->assertDontSee('Edit Project')
            ->assertDontSee('Delete Project');
    }

    public function test_project_mutation_routes_remain_admin_only(): void
    {
        $project = $this->createProject('Guarded Project', 'published');
        $trashedProject = $this->createProject('Trashed Project', 'draft');
        $trashedProject->delete();
        $image = ProjectImage::create([
            'project_id' => $project->id,
            'image' => 'projects/gallery/test.png',
        ]);
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('projects.create'))->assertForbidden();
        $this->get(route('projects.edit', $project))->assertForbidden();
        $this->post(route('projects.store'), [])->assertForbidden();
        $this->put(route('projects.update', $project), [])->assertForbidden();
        $this->delete(route('projects.destroy', $project))->assertForbidden();
        $this->get(route('projects.trash'))->assertForbidden();
        $this->patch(route('projects.restore', $trashedProject->id))->assertForbidden();
        $this->delete(route('projects.forceDelete', $trashedProject->id))->assertForbidden();
        $this->post(route('projects.images.store', $project), [])->assertForbidden();
        $this->put(route('projects.images.update', [$project, $image]), [])->assertForbidden();
        $this->delete(route('projects.images.destroy', [$project, $image]))->assertForbidden();
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function createProject(string $title, string $status, ?string $date = null, array $technologyIds = []): Project
    {
        $project = Project::create([
            'title' => $title,
            'description' => 'Project description used in workflow tests.',
            'status' => $status,
            'project_date' => $date,
        ]);
        $project->technologies()->sync($technologyIds);

        return $project;
    }

    private function pngUpload(string $name, int $width = 400, int $height = 300): UploadedFile
    {
        $imageData = '';

        for ($row = 0; $row < $height; $row++) {
            $imageData .= "\0".str_repeat("\0", $width * 3);
        }

        $chunk = static function (string $type, string $data): string {
            $content = $type.$data;

            return pack('N', strlen($data))
                .$content
                .pack('N', crc32($content));
        };

        $png = "\x89PNG\r\n\x1a\n"
            .$chunk('IHDR', pack('N2', $width, $height)."\x08\x02\x00\x00\x00")
            .$chunk('IDAT', gzcompress($imageData))
            .$chunk('IEND', '');

        return UploadedFile::fake()->createWithContent($name, $png);
    }
}
