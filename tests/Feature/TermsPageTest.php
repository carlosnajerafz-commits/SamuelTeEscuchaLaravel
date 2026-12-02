<?php

namespace Tests\Feature;

use Tests\TestCase;

class TermsPageTest extends TestCase
{
    public function test_terms_page_identifies_samuel_team_without_developer_credit_or_placeholders(): void
    {
        $response = $this->get(route('terms'));

        $response->assertOk();
        $response->assertSee('Samuel Hern&#225;ndez Cruz', false);
        $response->assertSee('https://maps.app.goo.gl/pS8VFPf7iK7U2AzM6', false);
        $response->assertDontSee('Gestionity');
        $response->assertDontSee('Correo institucional', false);
        $response->assertDontSee('[COMPLETAR', false);
    }
}
