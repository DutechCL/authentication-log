<?php

namespace Twgroup\AuthenticationLog;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Twgroup\AuthenticationLog\Commands\PruneAuthenticationLogsCommand;
use Twgroup\AuthenticationLog\Listeners\LogFailedLogin;
use Twgroup\AuthenticationLog\Listeners\LogLogout;
use Twgroup\AuthenticationLog\Listeners\LogSuccessfulLogin;
use Twgroup\AuthenticationLog\Services\AuthenticationLogRecorder;

class AuthenticationLogServiceProvider extends ServiceProvider
{
    /**
     * Register package services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/authentication-log.php',
            'authentication-log'
        );

        $this->app->singleton(AuthenticationLogRecorder::class, function () {
            return new AuthenticationLogRecorder();
        });
    }

    /**
     * Bootstrap package services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/authentication-log.php' => config_path('authentication-log.php'),
            ], 'authentication-log-config');

            $this->publishes([
                __DIR__ . '/../database/migrations/create_authentication_logs_table.php.stub' => database_path(
                    'migrations/' . date('Y_m_d_His') . '_create_authentication_logs_table.php'
                ),
            ], 'authentication-log-migrations');

            $this->commands([
                PruneAuthenticationLogsCommand::class,
            ]);
        }

        Event::listen(Login::class, LogSuccessfulLogin::class);
        Event::listen(Failed::class, LogFailedLogin::class);
        Event::listen(Logout::class, LogLogout::class);
    }
}
