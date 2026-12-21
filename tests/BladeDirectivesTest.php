<?php

namespace Larapack\MobileDetect\Tests;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

class BladeDirectivesTest extends TestCase
{
    protected function defineRoutes($router)
    {
        Route::get('/blade', function () {
            $results = [];

            foreach (['mobile', 'tablet', 'phone', 'desktop'] as $directive) {
                $results[$directive] = trim(Blade::render("@{$directive} yes @else no @end{$directive}"));
            }

            return $results;
        });
    }

    public function testDirectivesOnAPhone()
    {
        $this->get('/blade', ['User-Agent' => self::IPHONE])
            ->assertExactJson(['mobile' => 'yes', 'tablet' => 'no', 'phone' => 'yes', 'desktop' => 'no']);
    }

    public function testDirectivesOnATablet()
    {
        $this->get('/blade', ['User-Agent' => self::IPAD])
            ->assertExactJson(['mobile' => 'yes', 'tablet' => 'yes', 'phone' => 'no', 'desktop' => 'no']);
    }

    public function testDirectivesOnADesktop()
    {
        $this->get('/blade', ['User-Agent' => self::DESKTOP])
            ->assertExactJson(['mobile' => 'no', 'tablet' => 'no', 'phone' => 'no', 'desktop' => 'yes']);
    }
}
