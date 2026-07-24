<?php

namespace Twgroup\AuthenticationLog\Listeners;

use Illuminate\Auth\Events\Failed;
use Twgroup\AuthenticationLog\Services\AuthenticationLogRecorder;

class LogFailedLogin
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
     * @param  \Illuminate\Auth\Events\Failed  $event
     * @return void
     */
    public function handle(Failed $event)
    {
        $this->recorder->recordFailedLogin($event->user);
    }
}
