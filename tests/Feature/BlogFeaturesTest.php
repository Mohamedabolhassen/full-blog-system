<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

it('searches article titles and does not search their body text', function () {
    $titleMatch = Post::factory()->create([
        'title' => 'Laravel Search',
        'slug' => 'laravel-search',
        'content' => 'محتوى مختلف',
    ]);
    $bodyMatch = Post::factory()->create([
        'title' => 'مقال آخر',
        'slug' => 'other-article',
        'content' => 'Laravel Search',
    ]);

    $results = Post::search('Laravel Search')->pluck('id');

    expect($results)->toContain($titleMatch->id)->not->toContain($bodyMatch->id);
});

it('shows featured, recent and popular articles on the homepage', function () {
    $featuredPost = Post::factory()->create([
        'title' => 'مقال مميز',
        'slug' => 'featured-article',
        'is_featured' => true,
    ]);
    $popularPost = Post::factory()->create([
        'title' => 'المقال الأشهر',
        'slug' => 'popular-article',
    ]);
    $firstReader = User::factory()->create();
    $secondReader = User::factory()->create();
    $firstReader->likedPosts()->attach($popularPost);
    $secondReader->likedPosts()->attach($popularPost);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('مقالات مميزة')
        ->assertSee('مقال مميز')
        ->assertSee('المقال الأشهر')
        ->assertSee('2 إعجاب');
});

it('stores one like per user and removes it when unliked', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();

    $this->actingAs($user)->post(route('post.likes.store', $post))->assertRedirect();
    $this->post(route('post.likes.store', $post))->assertRedirect();
    $this->assertDatabaseCount('likes', 1);

    $this->delete(route('post.likes.destroy', $post))->assertRedirect();
    $this->assertDatabaseCount('likes', 0);
});

it('shows accurate dashboard counts', function () {
    $author = User::factory()->create();
    $category = Category::factory()->create();
    $post = Post::factory()->for($author, 'user')->for($category)->create([
        'is_featured' => true,
    ]);
    $post->comments()->create([
        'author_name' => 'قارئ',
        'content' => 'تعليق',
        'body' => 'تعليق',
    ]);

    $response = $this->actingAs($author)->get(route('dashboard'));

    $response->assertOk()->assertViewHas('stats', [
        'posts' => 1,
        'categories' => 1,
        'comments' => 1,
        'featured' => 1,
    ]);
});
