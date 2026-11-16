<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function admin_can_list_all_users_and_filter_by_role(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin->value]);
        $instructor = User::factory()->create(['role' => Role::Instructor->value]);
        $customer = User::factory()->create(['role' => Role::Customer->value]);

        $response = $this->actingAs($admin)->getJson('/admin/users');

        $response->assertOk()
            ->assertJsonCount(3, 'users');

        $filtered = $this->actingAs($admin)->getJson('/admin/users?role=instructor');

        $filtered->assertOk()
            ->assertJsonCount(1, 'users')
            ->assertJsonPath('users.0.id', $instructor->id);
    }

    #[Test]
    public function non_admin_cannot_access_user_management(): void
    {
        $customer = User::factory()->create(['role' => Role::Customer->value]);
        $target = User::factory()->create(['role' => Role::Customer->value]);

        $this->actingAs($customer)->getJson('/admin/users')->assertForbidden();
        $this->actingAs($customer)->patchJson("/admin/users/{$target->id}", [
            'role' => Role::Admin->value,
        ])->assertForbidden();
    }

    #[Test]
    public function admin_can_update_user_details_role_and_active_status(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin->value]);
        $user = User::factory()->create([
            'first_name' => 'Old',
            'last_name' => 'Name',
            'role' => Role::Customer->value,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->patchJson("/admin/users/{$user->id}", [
            'first_name' => 'New',
            'role' => Role::Instructor->value,
            'is_active' => false,
        ]);

        $response->assertOk()
            ->assertJsonPath('user.first_name', 'New')
            ->assertJsonPath('user.role', Role::Instructor->value)
            ->assertJsonPath('user.is_active', false);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'first_name' => 'New',
            'role' => Role::Instructor->value,
            'is_active' => 0,
        ]);
    }

    #[Test]
    public function admin_cannot_deactivate_or_demote_themselves(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin->value, 'is_active' => true]);

        $this->actingAs($admin)->patchJson("/admin/users/{$admin->id}", [
            'is_active' => false,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['is_active']);

        $this->actingAs($admin)->patchJson("/admin/users/{$admin->id}", [
            'role' => Role::Customer->value,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['role']);

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => Role::Admin->value,
            'is_active' => 1,
        ]);
    }
}
