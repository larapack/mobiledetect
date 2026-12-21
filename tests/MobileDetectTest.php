<?php

namespace Larapack\MobileDetect\Tests;

use Detection\MobileDetect as Detector;
use Illuminate\Support\Facades\Route;
use Larapack\MobileDetect\MobileDetect;

class MobileDetectTest extends TestCase
{
    protected function defineRoutes($router)
    {
        Route::get('/device', function () {
            return [
                'mobile' => MobileDetect::isMobile(),
                'tablet' => MobileDetect::isTablet(),
                'ios' => MobileDetect::is('iOS'),
                'android' => MobileDetect::isAndroidOS(),
            ];
        });
    }

    public function testItDetectsAPhone()
    {
        $this->get('/device', ['User-Agent' => self::IPHONE])
            ->assertExactJson(['mobile' => true, 'tablet' => false, 'ios' => true, 'android' => false]);
    }

    public function testItDetectsATablet()
    {
        $this->get('/device', ['User-Agent' => self::IPAD])
            ->assertExactJson(['mobile' => true, 'tablet' => true, 'ios' => true, 'android' => false]);
    }

    public function testItDetectsAndroid()
    {
        $this->get('/device', ['User-Agent' => self::ANDROID])
            ->assertJson(['mobile' => true, 'tablet' => false, 'android' => true]);
    }

    public function testItDetectsADesktop()
    {
        $this->get('/device', ['User-Agent' => self::DESKTOP])
            ->assertExactJson(['mobile' => false, 'tablet' => false, 'ios' => false, 'android' => false]);
    }

    public function testEachRequestGetsItsOwnDetector()
    {
        $this->get('/device', ['User-Agent' => self::IPHONE])->assertJson(['mobile' => true]);
        $this->get('/device', ['User-Agent' => self::DESKTOP])->assertJson(['mobile' => false]);
    }

    public function testARequestWithoutAUserAgentIsNotMobile()
    {
        $this->get('/device', ['User-Agent' => ''])->assertJson(['mobile' => false, 'tablet' => false]);
    }

    public function testTheDetectorCanBeResolvedFromTheContainer()
    {
        $this->assertInstanceOf(Detector::class, app('mobile-detect'));
        $this->assertSame(app(Detector::class), app('mobile-detect'));
    }

    public function testTheFacadeAliasIsRegistered()
    {
        $this->assertTrue(class_exists('MobileDetect'));
    }
}
