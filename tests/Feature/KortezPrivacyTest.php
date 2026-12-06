<?php

namespace Tests\Feature;

use Tests\TestCase;

class KortezPrivacyTest extends TestCase
{
    public function test_privacy_policy_is_public_and_explains_the_pilot_limits()
    {
        config(['app.key' => 'base64:' . base64_encode(str_repeat('p', 32))]);

        $this->get('/kortez/privacidad')
            ->assertOk()
            ->assertSee('Esteban Alejandro Valles')
            ->assertSee('esteban.valles780@gmail.com')
            ->assertSee('90 días')
            ->assertSee('no cuenta con borrado automático')
            ->assertSee('OpenAI')
            ->assertSee('confirmación humana')
            ->assertSee('id="eliminacion"', false);
    }
}
