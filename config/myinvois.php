<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MyInvois Middleware Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL of your MyInvois Middleware Gateway instance. This should
    | point to your middleware server that handles communication with the
    | official LHDN MyInvois system.
    |
    */

    'base_url' => env('MYINVOIS_MIDDLEWARE_BASE_URL', 'http://localhost:8000'),

    /*
    |--------------------------------------------------------------------------
    | API Key
    |--------------------------------------------------------------------------
    |
    | The API key used to authenticate requests to your MyInvois Middleware
    | Gateway. Keep this value secure and never commit it to version control.
    |
    */

    'api_key' => env('MYINVOIS_MIDDLEWARE_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | The maximum number of seconds to wait for a response from the middleware.
    | Increase this value if you experience timeout issues with large document
    | submissions.
    |
    */

    'timeout' => env('MYINVOIS_MIDDLEWARE_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Connection Timeout
    |--------------------------------------------------------------------------
    |
    | The maximum number of seconds to wait while trying to connect to the
    | middleware server.
    |
    */

    'connect_timeout' => env('MYINVOIS_MIDDLEWARE_CONNECT_TIMEOUT', 10),

    /*
    |--------------------------------------------------------------------------
    | Verify SSL
    |--------------------------------------------------------------------------
    |
    | Whether to verify SSL certificates when making requests. Set to false
    | only in development environments with self-signed certificates.
    |
    */

    'verify_ssl' => env('MYINVOIS_MIDDLEWARE_VERIFY_SSL', true),

];
