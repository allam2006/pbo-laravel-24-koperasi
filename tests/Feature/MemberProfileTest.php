<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class MemberProfileTest extends TestCase
{
    public function test_guest_is_redirected_to_login_from_home(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }
}
