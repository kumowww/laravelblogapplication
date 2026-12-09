<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_latest_posts_are_localized_and_show_recent_posts(): void
    {
        $author = User::factory()->create();
        $post = Post::create([
            'user_id' => $author->id,
            'title' => 'A story from the community',
            'content' => 'A useful story.',
        ]);

        $this->get(route('home', ['locale' => 'ru']))
            ->assertOk()
            ->assertSee('Создать пост')
            ->assertSee('Последние публикации')
            ->assertSee($post->title);

        $this->get(route('posts.index', ['locale' => 'ru']))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee($author->name);
    }

    public function test_guest_is_sent_to_the_localized_login_page_before_creating_a_post(): void
    {
        $this->get(route('posts.create', ['locale' => 'de']))
            ->assertRedirect(route('login', ['locale' => 'de']));
    }

    public function test_authenticated_user_can_publish_a_post(): void
    {
        $author = User::factory()->create();

        $this->actingAs($author)
            ->post(route('posts.store', ['locale' => 'en']), [
                'title' => 'A new beginning',
                'content' => 'A post written by a community member.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('posts', [
            'user_id' => $author->id,
            'title' => 'A new beginning',
            'content' => 'A post written by a community member.',
        ]);
    }

    public function test_post_detail_page_displays_the_post_and_author(): void
    {
        $author = User::factory()->create(['name' => 'Post Author']);
        $post = Post::create([
            'user_id' => $author->id,
            'title' => 'A published story',
            'content' => 'The full story text.',
        ]);

        $this->get(route('posts.show', ['locale' => 'en', 'post' => $post]))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('The full story text.')
            ->assertSee($author->name);
    }

    public function test_registration_creates_an_account_for_the_posting_flow(): void
    {
        $this->post(route('register.store', ['locale' => 'en']), [
            'name' => 'Blog Author',
            'email' => 'author@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home', ['locale' => 'en']));

        $this->assertDatabaseHas('users', ['email' => 'author@example.test']);
        $this->assertAuthenticated();
    }
}
