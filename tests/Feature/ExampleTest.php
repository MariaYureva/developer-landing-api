<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_landing_page_renders(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Разрабатываю', false)
            ->assertSee('id="contact-form"', false);
    }

    public function test_api_docs_page_renders(): void
    {
        $this->get('/docs')
            ->assertStatus(200)
            ->assertSee('swagger-ui', false);
    }
}
