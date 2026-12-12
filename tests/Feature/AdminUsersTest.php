<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an admin can view the users list with roles', function () {
    $admin = adminUsersAdmin();
    $user = User::factory()->create([
        'name' => 'Ali Emre',
        'email' => 'ali@example.com',
    ]);
    $role = Role::query()->firstOrCreate(['name' => 'user']);
    $user->roles()->sync([$role->id]);

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee('Users')
        ->assertSee('Ali Emre')
        ->assertSee('ali@example.com')
        ->assertSee('user')
        ->assertSee(route('admin.users.show', $user), false)
        ->assertSee('Ban User');
});

test('an admin can open user details', function () {
    $admin = adminUsersAdmin();
    $user = User::factory()->create([
        'name' => 'Ali Emre',
        'email' => 'ali@example.com',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.users.show', $user))
        ->assertOk()
        ->assertSee('User Details')
        ->assertSee('Ali Emre')
        ->assertSee('ali@example.com');
});

test('an admin can ban a user which deletes them from the database', function () {
    $admin = adminUsersAdmin();
    $user = User::factory()->create([
        'name' => 'Ali Emre',
    ]);
    $role = Role::query()->firstOrCreate(['name' => 'user']);
    $user->roles()->sync([$role->id]);

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $user))
        ->assertRedirect(route('admin.users.index'));

    $this->assertModelMissing($user);
    $this->assertDatabaseMissing('role_user', [
        'user_id' => $user->id,
        'role_id' => $role->id,
    ]);
});

test('an admin cannot ban their own account', function () {
    $admin = adminUsersAdmin();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('error');

    $this->assertModelExists($admin);
});

test('a user without the admin role cannot open the users list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.users.index'))
        ->assertForbidden();
});

function adminUsersAdmin(): User
{
    $admin = User::factory()->create([
        'name' => 'Admin',
        'email' => 'admin@mysite.com',
    ]);
    $role = Role::query()->firstOrCreate([
        'name' => 'admin',
    ]);
    $admin->roles()->sync([$role->id]);

    return $admin;
}
