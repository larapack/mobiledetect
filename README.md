> [!NOTE]
> **This project is archived.** 👋
>
> It was built for Laravel 4. For device detection today, use [mobiledetect/mobiledetectlib](https://github.com/serbanghita/Mobile-Detect) directly. The code stays here, read-only, for anyone who wants to look back or fork it.
>
> A big thank you to everyone who used it, reported issues and contributed over the years. 💛

# MobilDetect package for Laravel

[![Build Status](https://travis-ci.org/larapack/mobiledetect.svg)](https://travis-ci.org/larapack/laravel-mobiledetect)
[![Total Downloads](https://poser.pugx.org/larapack/mobiledetect/downloads.svg)](https://packagist.org/packages/larapack/mobiledetect)
[![Latest Stable Version](https://poser.pugx.org/larapack/mobiledetect/v/stable.svg)](https://packagist.org/packages/larapack/mobiledetect)
[![Latest Unstable Version](https://poser.pugx.org/larapack/mobiledetect/v/unstable.svg)](https://packagist.org/packages/larapack/mobiledetect)
[![License](https://poser.pugx.org/larapack/mobiledetect/license.svg)](https://packagist.org/packages/larapack/mobiledetect)

Info
====================

Version: 1.0    
Author: Mark Topper [[Facebook]](https://www.facebook.com/marktopper) [[Github]](https://github.com/marktopper) [[X]](https://x.com/marktopper)\
Website: [www.webman.io](https://www.webman.io/larapack/mobiledetect)   
Email: [mark@webman.io](mailto:mark@webman.io)

### Installation

First add the package to your composer by running command `composer require larapack/mobiledetect 1.*` or by adding the following code to `composer.json` followed by running the command `composer update`:
```
{
    "require": {
        "larapack/mobiledetect": "1.*"
    }
}
```

Add the alias to the aliases in your `app/config/app.php`:
```
'aliases' => array(
    // ...
    'MobileDetect' => 'Larapack\MobileDetect\MobileDetect',
)
```

### Usage

The following examples assume you use the MobileDetect class name as alias, but the packages is namespaced so you can name the facade as you wish.

```
$detect = MobileDetect;

if ($detect->isMobile()){
  // this is a mobile
}
else if ($detect->isTablet()){
  // this is a tablet
}

if ($detect->isIE()){
  // this is IE -.-'
}
```

More examples on http://mobiledetect.net/
