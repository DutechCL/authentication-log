<?php

namespace Twgroup\AuthenticationLog\Listeners;

use Illuminate\Auth\Events\Login;
use Twgroup\AuthenticationLog\Services\AuthenticationLogRecorder;

class LogSuccessfulLogin
{
    /**
     * @var \Twgroup\AuthenticationLog\Services\AuthenticationLogRecorder
     */
    protected $recorder;

    /**
     * @param  \Twgroup\AuthenticationLog\Services\AuthenticationLogRecorder  $recorder
     */
    public function __construct(AuthenticationLogRecorder $recorder)
    {
        $this->recorder = $recorder;
    }

    /**
     * Handle the event.
     *
     * @param  \Illuminate\Auth\Events\Login  $event
     * @return void
     */
    public function handle(Login $event)
    {
        if ($event->user === null) {
            return;
        }

        $this->recorder->recordSuccessfulLogin($event->user);
    }
}
