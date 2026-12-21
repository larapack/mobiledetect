<?php

namespace Larapack\MobileDetect;

use Detection\MobileDetect as Detector;
use Illuminate\Support\Facades\Facade;

/**
 * @method static bool isMobile()
 * @method static bool isTablet()
 * @method static bool is(string $ruleName)
 * @method static string|float|bool version(string $propertyName, string $type = 'text')
 * @method static string|null getUserAgent()
 *
 * @see \Detection\MobileDetect
 */
class MobileDetect extends Facade
{
    /**
     * Resolve the detector on every call, so it always matches the current request.
     *
     * @var bool
     */
    protected static $cached = false;

    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return Detector::class;
    }
}
