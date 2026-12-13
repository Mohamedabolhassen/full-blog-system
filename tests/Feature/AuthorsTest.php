<?php

use App\Models\Post;
use App\Models\User;

it('shows the post author on the homepage and article page', function () {
    $author = User::factory()->create(['name' => 'ليلى الكاتبة']);
    $post = Post::factory()->for($author, 'user')->create();

    $homepageResponse = $this->actingAs($author)->get(route('home'));
    $articleResponse = $this->get(route('post.show', $post));

    $homepageResponse->assertOk()->assertSee('ليلى الكاتبة');
    $articleResponse->assertOk()->assertSee('ليلى الكاتبة');
});

it('relates an author to their posts and each post to its author', function () {
    $author = User::factory()->create();
    $posts = Post::factory()->count(2)->for($author, 'user')->create();

    expect($author->posts)->toHaveCount(2);
    expect($posts->first()->user->is($author))->toBeTrue();
});
