<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjectFeatureTest extends TestCase
{
    /**
     * Test if the login page loads successfully.
     */
    public function test_login_page_returns_200(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /**
     * Test if the Google SSO route redirects successfully.
     */
    public function test_google_redirect_returns_302(): void
    {
        $response = $this->get('/auth/google');

        $response->assertStatus(302);
    }
}
