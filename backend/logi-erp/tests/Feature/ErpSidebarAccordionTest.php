<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErpSidebarAccordionTest extends TestCase
{
    public function test_dashboard_includes_exclusive_sidebar_accordion_markup(): void
    {
        $response = $this->get('/dashboard');

        $response->assertOk();
        $response->assertSee('erp-sidebar__accordion', false);
        $response->assertSee('erp-acc-vehicle-trigger', false);
        $response->assertSee('erp-acc-vendor-trigger', false);
        $response->assertSee('erp-acc-driver-trigger', false);
        $response->assertSee('aria-controls="erp-acc-vehicle-panel"', false);
        $response->assertSee('erp-sidebar__sublink', false);
    }
}
