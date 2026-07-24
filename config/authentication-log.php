<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Table name
    |--------------------------------------------------------------------------
    */
    'table' => 'authentication_logs',

    /*
    |--------------------------------------------------------------------------
    | Retention days
    |--------------------------------------------------------------------------
    |
    | Records older than this many days (based on login_at) are deleted by
    | the authentication-log:prune Artisan command.
    |
    */
    'retention_days' => (int) env('AUTHENTICATION_LOG_RETENTION_DAYS', 90),

    /*
    |--------------------------------------------------------------------------
    | What to log
    |--------------------------------------------------------------------------
    */
    'log_successful' => true,
    'log_failed' => true,
    'log_logout' => true,

];
