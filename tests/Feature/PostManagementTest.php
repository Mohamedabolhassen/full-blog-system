<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

it('creates an article for the signed-in author', function () {
    $author = User::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($author)->post(route('post.store'), [
        'title' => 'مقال جديد',
        'slug' => 'new-article',
        'category_id' => $category->id,
        'content' => 'محتوى المقال',
        'is_featured' => '1',
    ]);

    $post = Post::where('slug', 'new-article')->firstOrFail();

    $response->assertRedirectToRoute('post.show', ['post' => $post]);
    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'user_id' => $author->id,
        'is_featured' => true,
    ]);
});

it('allows an owner to update and soft delete their article', function () {
    $author = User::factory()->create();
    $post = Post::factory()->for($author, 'user')->create([
        'title' => 'قبل التعديل',
        'slug' => 'article-to-edit',
    ]);

    $this->actingAs($author)
        ->put(route('post.update', $post), [
            'title' => 'بعد التعديل',
            'slug' => 'article-to-edit',
            'category_id' => $post->category_id,
            'content' => $post->content,
            'is_featured' => '0',
        ])
        ->assertRedirectToRoute('post.show', ['post' => $post]);

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'بعد التعديل',
    ]);

    $this->get(route('post.show', $post))->assertOk();

    $this->delete(route('post.destroy', $post))
        ->assertRedirectToRoute('home');

    $this->assertSoftDeleted($post);
    $this->get(route('post.show', $post))->assertNotFound();
});

it('forbids another user from editing or deleting an article', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $post = Post::factory()->for($owner, 'user')->create();

    $this->actingAs($otherUser)
        ->get(route('post.edit', $post))
        ->assertForbidden();

    $this->put(route('post.update', $post), [
        'title' => 'محاولة تعديل',
        'slug' => $post->slug,
        'category_id' => $post->category_id,
        'content' => $post->content,
    ])->assertForbidden();

    $this->delete(route('post.destroy', $post))->assertForbidden();

    $this->assertNotSoftDeleted($post);
});

it('rejects duplicate article slugs', function () {
    $author = User::factory()->create();
    $category = Category::factory()->create();
    Post::factory()->create(['slug' => 'existing-slug']);

    $response = $this->actingAs($author)->from(route('post.create'))->post(route('post.store'), [
        'title' => 'مقال آخر',
        'slug' => 'existing-slug',
        'category_id' => $category->id,
        'content' => 'محتوى المقال',
    ]);

    $response->assertSessionHasErrors('slug');
    $this->assertDatabaseCount('posts', 1);
});
