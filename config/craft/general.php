<?php
/**
 * General Configuration
 *
 * All of your system's general configuration settings go in here. You can see a
 * list of the available settings in vendor/craftcms/cms/src/config/GeneralConfig.php.
 *
 * @see \CraftCms\Cms\Config\GeneralConfig
 * @link https://craftcms.com/docs/5.x/reference/config/general.html
 */

use CraftCms\Cms\Config\GeneralConfig;
use CraftCms\Cms\Config\ImagesConfig;
use CraftCms\Cms\Config\RoutingConfig;
use CraftCms\Cms\Config\SecurityConfig;
use CraftCms\Cms\Config\UsersConfig;

return GeneralConfig::create()
    // Set the default week start day for date pickers (0 = Sunday, 1 = Monday, etc.)
    ->defaultWeekStartDay(1)
    // Preload Single entries as Twig variables
    ->preloadSingles()
    // Prevent user enumeration attacks
    ->security(SecurityConfig::create()->preventUserEnumeration())
    // Prevent the front-end Login page
    ->routing(RoutingConfig::create()->loginPath(false))
    // Set the @webroot alias so the clear-caches command knows where to find CP resources
    ->aliases([
        '@webroot' => public_path(),
    ])
    // Match partial words in searches
    ->defaultSearchTermOptions([
        'subLeft' => true,
        'subRight' => true,
    ])
    ->disallowRobots(true)
    ->users(UsersConfig::create()->useEmailAsUsername())
    ->images(ImagesConfig::create()->upscale(false)->transformGifs(false))
    // Europa's control panel icon and login page logo, from ASSET_URL on the hosted demos
    ->cpIconUrl(rtrim((string) env('ASSET_URL'), '/').'/assets/images/cp-icon.svg')
    ->cpLogoUrl(rtrim((string) env('ASSET_URL'), '/').'/assets/images/cp-logo.svg')
;
