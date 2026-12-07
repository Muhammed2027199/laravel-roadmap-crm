<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_project_with_attachment(): void
    {
        Storage::fake('public');

        $role = Role::create(['name' => 'admin']);
        $permission = Permission::create(['name' => 'create projects']);
        $role->syncPermissions([$permission]);

        $admin = User::factory()->create();
        $admin->assignRole($role);

        $client = Client::factory()->create();

        $this->actingAs($admin)->post(route('projects.store'), [
            'client_id' => $client->id,
            'title' => 'Project with file',
            'status' => 'new',
            'attachment' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('projects.index'));

        $project = Project::where('title', 'Project with file')->first();

        $this->assertNotNull($project);
        $this->assertCount(1, $project->getMedia('attachments'));
    }
    
}
