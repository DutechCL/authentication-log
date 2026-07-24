<?php

namespace Twgroup\AuthenticationLog\Listeners;

use Illuminate\Auth\Events\Logout;
use Twgroup\AuthenticationLog\Services\AuthenticationLogRecorder;

class LogLogout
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
     * @param  \Illuminate\Auth\Events\Logout  $event
     * @return void
     */
    public function handle(Logout $event)
    {
        if ($event->user === null) {
            return;
        }

        $this->recorder->recordLogout($event->user);
    }
}
