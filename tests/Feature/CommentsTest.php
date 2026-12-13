<?php

use App\Models\Post;

it('stores a valid public comment for the post', function () {
    $post = Post::factory()->create();

    $response = $this->post(route('comments.store', $post), [
        'author_name' => 'مها',
        'content' => 'مقال رائع',
    ]);

    $response->assertRedirectToRoute('post.show', ['post' => $post]);
    $this->assertDatabaseHas('comments', [
        'post_id' => $post->id,
        'user_id' => null,
        'author_name' => 'مها',
        'content' => 'مقال رائع',
        'body' => 'مقال رائع',
    ]);
});

it('rejects a comment without a name or content', function () {
    $post = Post::factory()->create();

    $response = $this->post(route('comments.store', $post), []);

    $response->assertInvalid([
        'author_name' => 'The author name field is required.',
        'content' => 'The content field is required.',
    ]);
    $this->assertDatabaseCount('comments', 0);
});

it('renders comments across pages and escapes their content', function () {
    $post = Post::factory()->create();
    $post->comments()->create([
        'author_name' => 'اسم قديم',
        'content' => '<script>تعليق ضار</script>',
        'body' => '<script>تعليق ضار</script>',
    ]);

    foreach (range(1, 10) as $number) {
        $post->comments()->create([
            'author_name' => 'قارئ',
            'content' => "تعليق حديث {$number}",
            'body' => "تعليق حديث {$number}",
        ]);
    }

    $firstPage = $this->get(route('post.show', $post));
    $secondPage = $this->get(route('post.show', $post).'?page=2');

    $firstPage->assertOk()->assertDontSee('اسم قديم');
    $secondPage->assertOk()
        ->assertSee('اسم قديم')
        ->assertSee('&lt;script&gt;تعليق ضار&lt;/script&gt;', false)
        ->assertDontSee('<script>تعليق ضار</script>', false);
});
