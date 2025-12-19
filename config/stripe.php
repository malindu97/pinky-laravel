<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Stripe Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Stripe payment gateway integration
    |
    */

    // Stripe API Keys
    'key' => env('STRIPE_KEY', ''),
    'secret' => env('STRIPE_SECRET', ''),

    // Webhook Secret (for verifying webhook signatures)
    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', ''),
    
    // CLI Webhook Secret (for local development with Stripe CLI)
    'cli_webhook_secret' => env('STRIPE_CLI_WEBHOOK_SECRET', ''),

    // Currency
    'currency' => env('STRIPE_CURRENCY', 'usd'),

    // Webhook URL
    'webhook_url' => env('STRIPE_WEBHOOK_URL', env('APP_URL') . '/orders/stripe/webhook'),
];
