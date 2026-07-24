<?php

namespace Twgroup\AuthenticationLog\Traits;

use Twgroup\AuthenticationLog\Models\AuthenticationLog;

trait HasAuthenticationLogs
{
    /**
     * Get the authentication logs for the authenticatable model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function authenticationLogs()
    {
        return $this->morphMany(AuthenticationLog::class, 'authenticatable');
    }
}
