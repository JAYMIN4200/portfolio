<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Media::flush();
    }

    public function test_cover_image_is_shown_on_listing_and_detail_pages(): void
    {
        Storage::disk('public')->put('posts/test-cover.svg', '<svg></svg>');
        Media::flush();

        $post = Post::create([
            'title' => 'Cover Test',
            'slug' => 'cover-test',
            'excerpt' => 'A short summary.',
            'content' => 'Article body.',
            'image' => 'posts/test-cover.svg',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('storage/posts/test-cover.svg', false);

        $this->get(route('blog.show', $post->slug))
            ->assertOk()
            ->assertSee('storage/posts/test-cover.svg', false);
    }
}
