<?php

/*
|--------------------------------------------------------------------------
| Trusted Proxies
|--------------------------------------------------------------------------
|
| The hosted demo runs behind a load balancer that terminates HTTPS. Trusting
| its X-Forwarded-* headers makes Laravel generate https:// URLs, as Craft 5
| did by default. Set TRUSTED_PROXIES to a comma-separated list of IP
| addresses or CIDR ranges to trust only those.
|
*/

return [
    'proxies' => env('TRUSTED_PROXIES', '*'),
];
