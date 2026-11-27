<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Media::flush();
    }

    public function test_project_image_is_shown_on_listing_and_detail_pages(): void
    {
        Storage::disk('public')->put('projects/test-cover.svg', '<svg></svg>');
        Media::flush();

        $project = Project::create([
            'title' => 'Cover Test Project',
            'slug' => 'cover-test-project',
            'description' => 'A short description.',
            'image' => 'projects/test-cover.svg',
            'technologies' => ['Laravel'],
        ]);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('storage/projects/test-cover.svg', false);

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('storage/projects/test-cover.svg', false);
    }
}
