<?php

namespace Larapack\MobileDetect;

use Detection\MobileDetect as Detector;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class MobileDetectServiceProvider extends ServiceProvider
{
    /**
     * Register the detector for the current request.
     *
     * The binding is scoped, so it is rebuilt for every request, including under Laravel Octane.
     *
     * @return void
     */
    public function register()
    {
        $this->app->scoped(Detector::class, function ($app) {
            $request = $app['request'];

            // Read headers from the Laravel request, not from PHP's $_SERVER.
            $detector = new Detector(null, ['autoInitOfHttpHeaders' => false]);
            $detector->setHttpHeaders($request->server->all());
            $detector->setUserAgent((string) $request->userAgent());

            return $detector;
        });

        $this->app->alias(Detector::class, 'mobile-detect');

        // A new request (Octane, queue workers, tests) gets a new detector.
        $this->app->rebinding('request', function ($app) {
            $app->forgetInstance(Detector::class);
        });
    }

    /**
     * Register the Blade directives.
     *
     * @return void
     */
    public function boot()
    {
        $detector = function () {
            return $this->app->make(Detector::class);
        };

        // Phones and tablets.
        Blade::if('mobile', function () use ($detector) {
            return $detector()->isMobile();
        });

        Blade::if('tablet', function () use ($detector) {
            return $detector()->isTablet();
        });

        // Phones only.
        Blade::if('phone', function () use ($detector) {
            return $detector()->isMobile() && ! $detector()->isTablet();
        });

        Blade::if('desktop', function () use ($detector) {
            return ! $detector()->isMobile();
        });
    }
}
