<?php

use App\Models\Project;
use App\Models\Stack;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

it('returns only published projects on the public index', function (): void {
    $published = Project::factory()->create([
        'title' => 'Published App',
        'slug' => 'published-app',
        'sort_order' => 1,
        'is_published' => true,
    ]);
    $draft = Project::factory()->draft()->create(['slug' => 'draft-app']);

    Stack::factory()->create(['project_id' => $published->id, 'name' => 'Laravel']);
    Stack::factory()->create(['project_id' => $draft->id, 'name' => 'Laravel']);

    $this->getJson('/api/projects?stack=Laravel')
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'published-app')
        ->assertJsonMissingPath('links')
        ->assertJsonMissingPath('meta')
        ->assertJsonMissing(['slug' => 'draft-app'])
        ->assertJsonPath('data.0.stacks.0.name', 'Laravel')
        ->assertJsonMissingPath('data.0.stacks.0.slug')
        ->assertJsonMissingPath('data.0.stacks.0.icon')
        ->assertJsonMissingPath('data.0.stacks.0.color')
        ->assertJsonMissingPath('data.0.stacks.0.sort_order');
});

it('returns all public projects without pagination metadata', function (): void {
    Project::factory()->count(15)->create(['is_published' => true]);
    Project::factory()->draft()->create();

    $response = $this->getJson('/api/projects');

    $response
        ->assertOk()
        ->assertJsonMissingPath('links')
        ->assertJsonMissingPath('meta');

    expect($response->json('data'))->toHaveCount(15);
});

it('hides draft project details from public requests', function (): void {
    Project::factory()->draft()->create(['slug' => 'hidden-project']);

    $this->getJson('/api/projects/hidden-project')
        ->assertNotFound();
});

it('requires admin authentication for admin endpoints', function (): void {
    $this->getJson('/api/admin/projects')
        ->assertUnauthorized();
});

it('creates a project with stack assignments and normalized image paths', function (): void {
    Storage::fake(config('filesystems.default'));
    Sanctum::actingAs(User::factory()->create());

    $response = $this->post('/api/admin/projects', [
        'title' => 'My Portfolio App',
        'slug' => 'my-portfolio-app',
        'short_description' => 'A portfolio project',
        'tag' => 'pet-project',
        'description' => 'Longer copy',
        'project_url' => 'https://example.com',
        'repository_url' => 'https://github.com/example/repo',
        'sort_order' => 3,
        'is_published' => true,
        'stacks' => json_encode([
            ['name' => 'front-end', 'technologies' => 'react, tailwind, sass, framer-motion'],
        ]),
        'cover' => UploadedFile::fake()->image('cover.webp', 800, 600),
        'project' => UploadedFile::fake()->image('project.webp', 1600, 1200),
    ], ['Accept' => 'application/json'])
        ->assertCreated()
        ->assertJsonPath('data.tag', 'pet-project')
        ->assertJsonPath('data.cover_image_path', 'covers/1/my-portfolio-app-cover.webp')
        ->assertJsonPath('data.project_image_path', 'project/1/my-portfolio-app-project.webp')
        ->assertJsonPath('data.stacks.0.name', 'front-end')
        ->assertJsonPath('data.stacks.0.technologies', 'react, tailwind, sass, framer-motion');

    expect($response->json('data.cover_image_url'))->toContain('?v=');
    expect($response->json('data.project_image_url'))->toContain('?v=');

    Storage::disk(config('filesystems.default'))->assertExists('covers/1/my-portfolio-app-cover.webp');
    Storage::disk(config('filesystems.default'))->assertExists('project/1/my-portfolio-app-project.webp');
});

it('prevents deleting the last administrator', function (): void {
    $admin = User::factory()->create();
    Sanctum::actingAs($admin);

    $this->deleteJson("/api/admin/users/{$admin->id}")
        ->assertUnprocessable()
        ->assertJsonPath('message', 'At least one administrator must remain.');
});
