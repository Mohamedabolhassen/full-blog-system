<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

it('creates updates and deletes a category', function () {
    $user = User::factory()->create();
    $categoryData = [
        'name' => 'Laravel',
        'topic' => 'تطوير الويب',
        'bio' => 'مقالات عن Laravel',
    ];

    $createResponse = $this->actingAs($user)->post(route('categories.store'), $categoryData);
    $category = Category::where('name', 'Laravel')->firstOrFail();

    $createResponse->assertRedirectToRoute('categories.show', ['category' => $category]);
    $this->assertDatabaseHas('categories', $categoryData);

    $this->actingAs($user)
        ->put(route('categories.update', $category), [
            'name' => 'Laravel 13',
            'topic' => 'تطوير الويب',
            'bio' => 'نبذة محدثة',
        ])
        ->assertRedirectToRoute('categories.show', ['category' => $category]);

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'name' => 'Laravel 13',
        'bio' => 'نبذة محدثة',
    ]);

    $this->delete(route('categories.destroy', $category))->assertRedirectToRoute('categories.index');
    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

it('does not delete a category that contains active or soft-deleted articles', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $post = Post::factory()->for($category)->create();
    $post->delete();

    $this->actingAs($user)
        ->from(route('categories.index'))
        ->delete(route('categories.destroy', $category))
        ->assertSessionHasErrors('category')
        ->assertRedirect(route('categories.index'));

    $this->assertModelExists($category);
});

it('requires authentication to manage categories', function () {
    $category = Category::factory()->create();

    $this->get(route('categories.create'))->assertRedirectToRoute('login');
    $this->put(route('categories.update', $category), [
        'name' => 'اسم',
        'topic' => 'موضوع',
        'bio' => 'نبذة',
    ])->assertRedirectToRoute('login');
});
