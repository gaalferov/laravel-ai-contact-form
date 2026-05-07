<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI Model
    |--------------------------------------------------------------------------
    |
    | The OpenAI model used for classifying contact form submissions.
    |
    */
    'ai_model' => env('OPENAI_MODEL', 'gpt-4o-mini'),

    /*
    |--------------------------------------------------------------------------
    | Team Routing Map
    |--------------------------------------------------------------------------
    |
    | Maps AI classification categories to team email addresses.
    | When a contact form submission is classified, the notification
    | email is sent to the corresponding team.
    |
    */
    'routing' => [
        'sales' => env('ROUTE_SALES_EMAIL', 'sales@yourdomain.com'),
        'support' => env('ROUTE_SUPPORT_EMAIL', 'support@yourdomain.com'),
        'partnership' => env('ROUTE_PARTNERSHIPS_EMAIL', 'partnerships@yourdomain.com'),
        'other' => env('ROUTE_DEFAULT_EMAIL', 'info@yourdomain.com'),
    ],
];
