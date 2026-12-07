<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::create(['name' => 'admin']);

        $permissions = [
            'view clients',
            'create clients',
            'edit clients',
            'delete clients',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $role->syncPermissions($permissions);

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_guest_cannot_see_clients(): void
    {
        $this->get(route('clients.index'))->assertRedirect(route('login'));
    }
    public function test_admin_can_list_clients(): void
    {
        $admin = $this->admin();
        Client::factory()->count(3)->create();

        $this->actingAs($admin)
            ->get(route('clients.index'))
            ->assertOk();
    }

    public function test_admin_can_create_client(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('clients.store'), [
            'name' => 'Acme',
            'email' => 'acme@example.com',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('clients.index'));

        $this->assertDatabaseHas('clients', ['name' => 'Acme']);
    }
    public function test_client_needs_a_name(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('clients.store'), ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_client(): void
    {
        $admin = $this->admin();
        $client = Client::factory()->create();

        $this->actingAs($admin)
            ->put(route('clients.update', $client), [
                'name' => 'Updated Name',
                'email' => $client->email,
                'is_active' => 1,
            ])
            ->assertRedirect(route('clients.index'));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_admin_can_delete_client(): void
    {
        $admin = $this->admin();
        $client = Client::factory()->create();

        $this->actingAs($admin)
            ->delete(route('clients.destroy', $client))
            ->assertRedirect(route('clients.index'));

        $this->assertSoftDeleted('clients', ['id' => $client->id]);
    }
}
