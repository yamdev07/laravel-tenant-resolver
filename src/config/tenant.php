<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tenant Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default tenant resolution driver.
    | Supported: "subdomain", "header", "custom"
    |
    */

    'driver' => env('TENANT_DRIVER', 'subdomain'),

    /*
    |--------------------------------------------------------------------------
    | Header Name
    |--------------------------------------------------------------------------
    |
    | When using the "header" driver, this header name will be used
    | to extract the tenant identifier from the request.
    |
    */

    'header_name' => env('TENANT_HEADER_NAME', 'X-Tenant-ID'),

    /*
    |--------------------------------------------------------------------------
    | Custom Resolver
    |--------------------------------------------------------------------------
    |
    | When using the "custom" driver, you can specify a custom resolver class
    | that implements the tenant resolution logic. The class should have a
    | "resolve(Request $request)" method that returns the tenant identifier.
    |
    */

    'custom_resolver' => env('TENANT_CUSTOM_RESOLVER', null),
];
