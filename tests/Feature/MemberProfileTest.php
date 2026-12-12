<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_home(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_member_can_view_their_profile_edit_form(): void
    {
        $member = Member::factory()->create();

        $this->actingAs($member->user)
            ->get(route('member.profile.edit'))
            ->assertOk()
            ->assertViewIs('member.profile.edit')
            ->assertSee($member->member_code)
            ->assertSee($member->user->email);
    }

    public function test_guest_is_redirected_and_admin_cannot_update_a_member_profile(): void
    {
        $member = Member::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->get(route('member.profile.edit'))
            ->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->put(route('member.profile.update'), [
                'name' => 'Nama Tidak Sah',
                'email' => 'admin@example.test',
                'phone' => '081234567890',
                'address' => 'Alamat tidak sah',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $member->user_id,
            'name' => $member->user->name,
            'email' => $member->user->email,
        ]);
    }

    public function test_member_can_update_their_profile(): void
    {
        $member = Member::factory()->create();
        $user = $member->user;

        $response = $this->actingAs($user)->put(route('member.profile.update'), [
            'name' => 'Nama Anggota Baru',
            'email' => $user->email,
            'phone' => '081234567890',
            'address' => 'Jalan Merdeka No. 10',
        ]);

        $response->assertRedirect(route('member.profile.edit'));
        $response->assertSessionHas('success', 'Profil berhasil diperbarui.');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Anggota Baru',
            'email' => $user->email,
        ]);
        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'phone' => '081234567890',
            'address' => 'Jalan Merdeka No. 10',
        ]);
    }

    public function test_member_cannot_update_profile_with_an_email_owned_by_another_user(): void
    {
        $member = Member::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($member->user)->from(route('member.profile.edit'))->put(route('member.profile.update'), [
            'name' => 'Nama Tidak Tersimpan',
            'email' => $otherUser->email,
            'phone' => '081234567890',
            'address' => 'Alamat tidak tersimpan',
        ]);

        $response->assertRedirect(route('member.profile.edit'));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', [
            'id' => $member->user_id,
            'name' => $member->user->name,
            'email' => $member->user->email,
        ]);
    }
}
