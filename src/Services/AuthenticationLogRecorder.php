<?php

namespace Twgroup\AuthenticationLog\Services;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Twgroup\AuthenticationLog\Models\AuthenticationLog;

class AuthenticationLogRecorder
{
    /**
     * Record a successful login.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable  $user
     * @return \Twgroup\AuthenticationLog\Models\AuthenticationLog|null
     */
    public function recordSuccessfulLogin(Authenticatable $user)
    {
        if (! config('authentication-log.log_successful', true)) {
            return null;
        }

        return AuthenticationLog::query()->create([
            'authenticatable_type' => get_class($user),
            'authenticatable_id' => $user->getAuthIdentifier(),
            'ip_address' => $this->ipAddress(),
            'user_agent' => $this->userAgent(),
            'login_at' => Carbon::now(),
            'login_successful' => true,
            'logout_at' => null,
        ]);
    }

    /**
     * Record a failed login attempt.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable|null  $user
     * @return \Twgroup\AuthenticationLog\Models\AuthenticationLog|null
     */
    public function recordFailedLogin($user = null)
    {
        if (! config('authentication-log.log_failed', true)) {
            return null;
        }

        $type = null;
        $id = null;

        if ($user instanceof Authenticatable) {
            $type = get_class($user);
            $id = $user->getAuthIdentifier();
        }

        return AuthenticationLog::query()->create([
            'authenticatable_type' => $type,
            'authenticatable_id' => $id,
            'ip_address' => $this->ipAddress(),
            'user_agent' => $this->userAgent(),
            'login_at' => Carbon::now(),
            'login_successful' => false,
            'logout_at' => null,
        ]);
    }

    /**
     * Mark the latest open successful login as logged out.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable  $user
     * @return \Twgroup\AuthenticationLog\Models\AuthenticationLog|null
     */
    public function recordLogout(Authenticatable $user)
    {
        if (! config('authentication-log.log_logout', true)) {
            return null;
        }

        /** @var \Twgroup\AuthenticationLog\Models\AuthenticationLog|null $log */
        $log = AuthenticationLog::query()
            ->where('authenticatable_type', get_class($user))
            ->where('authenticatable_id', $user->getAuthIdentifier())
            ->where('login_successful', true)
            ->whereNull('logout_at')
            ->orderByDesc('login_at')
            ->orderByDesc('id')
            ->first();

        if ($log === null) {
            return null;
        }

        $log->logout_at = Carbon::now();
        $log->save();

        return $log;
    }

    /**
     * @return string|null
     */
    protected function ipAddress()
    {
        $request = $this->request();

        return $request ? $request->ip() : null;
    }

    /**
     * @return string|null
     */
    protected function userAgent()
    {
        $request = $this->request();

        return $request ? $request->userAgent() : null;
    }

    /**
     * @return \Illuminate\Http\Request|null
     */
    protected function request()
    {
        if (! app()->bound('request')) {
            return null;
        }

        $request = app('request');

        return $request instanceof Request ? $request : null;
    }
}
