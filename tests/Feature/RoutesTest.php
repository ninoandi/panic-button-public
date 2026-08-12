<?php

namespace Tests\Feature;

use Tests\TestCase;

class RoutesTest extends TestCase
{
    public function test_dashboard_route_is_available(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_all_page_routes_are_available(): void
    {
        foreach (['/rekap', '/user', '/stats', '/detail-perumahan', '/detail-grafik'] as $route) {
            $this->get($route)->assertOk();
        }
    }
}
