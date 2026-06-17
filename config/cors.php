<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    // Defines the paths where CORS settings will be applied. 
    // 'api/*' ensures it applies to all your API routes.
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // Matches the HTTP methods allowed (e.g., GET, POST, PUT, DELETE). 
    // '*' means all methods are allowed.
    'allowed_methods' => ['*'],

    // Matches the origins (frontend URLs) that are allowed to make requests.
    // Replace '*' with your actual frontend URL (e.g., 'http://localhost:3000') in production.
    'allowed_origins' => ['*'],

    // Matches the origins patterns if you use wildcards for subdomains (e.g., '*.example.com')
    'allowed_origins_patterns' => [],

    // Sets the headers that the client is allowed to send.
    'allowed_headers' => ['*'],

    // Sets which response headers can be exposed to the browser.
    'exposed_headers' => [],

    // How long (in seconds) the results of a preflight request can be cached.
    'max_age' => 0,

    // Set to true if you need to support cookies, HTTP authentication, or TLS client certificates.
    // IMPORTANT: If 'supports_credentials' is true, 'allowed_origins' CANNOT be ['*']. 
    // You must specify exact URLs.
    'supports_credentials' => false,

];