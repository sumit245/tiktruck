<?php

namespace Tests\Feature;

use Tests\TestCase;

class UiSchemaApiTest extends TestCase
{
    public function test_mobile_home_schema_endpoint_returns_component_envelope(): void
    {
        $response = $this->getJson('/api/v1/ui/mobile/home');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'screen',
                'version',
                'components' => [
                    '*' => ['type', 'version', 'props', 'actions', 'meta'],
                ],
            ]);
    }

    public function test_components_endpoint_returns_banner_and_coupon_types(): void
    {
        $response = $this->getJson('/api/v1/ui/components');

        $response
            ->assertOk()
            ->assertJsonFragment(['type' => 'banner'])
            ->assertJsonFragment(['type' => 'coupon']);
    }
}
