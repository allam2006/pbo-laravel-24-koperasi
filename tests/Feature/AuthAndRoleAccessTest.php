<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_access_admin_dashboard_but_not_member_routes(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@koperasi.test',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'admin@koperasi.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('member.dashboard'))->assertForbidden();
    }

    public function test_member_can_login_and_access_member_dashboard_but_not_admin_routes(): void
    {
        $member = Member::factory()->create();
        $user = $member->user;

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('member.dashboard'));
        $this->actingAs($user)->get(route('member.dashboard'))->assertOk();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('member.dashboard'))->assertRedirect(route('login'));
    }

    public function test_new_member_can_register_and_profile_is_created(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Anggota Baru',
            'email' => 'baru@koperasi.test',
            'nik' => '3273010101990001',
            'phone' => '081299998888',
            'address' => 'Jl. Kebangsaan No. 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('member.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'baru@koperasi.test',
            'role' => 'member',
        ]);
        $this->assertDatabaseHas('members', [
            'nik' => '3273010101990001',
            'status' => 'active',
        ]);
    }
}
