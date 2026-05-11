<?php

namespace Tests\Feature;

use Tests\TestCase;

class UiComponentsRenderTest extends TestCase
{
    public function test_showcase_page_renders_component_markups(): void
    {
        $response = $this->get('/components-showcase');

        $response
            ->assertOk()
            ->assertSee('Reusable Components Showcase')
            ->assertSee('tt-ui-table', false)
            ->assertSee('tt-ui-mobile-coupon', false)
            ->assertSee('aria-describedby="route_name-hint"', false);
    }
}
