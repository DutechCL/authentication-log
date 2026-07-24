<?php

namespace Twgroup\AuthenticationLog\Tests;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Twgroup\AuthenticationLog\Models\AuthenticationLog;
use Twgroup\AuthenticationLog\Services\AuthenticationLogRecorder;

class AuthenticationLogRecorderTest extends TestCase
{
    public function test_it_records_a_successful_login()
    {
        $user = TestUser::query()->create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'secret',
        ]);

        $log = app(AuthenticationLogRecorder::class)->recordSuccessfulLogin($user);

        $this->assertNotNull($log);
        $this->assertTrue($log->login_successful);
        $this->assertSame(TestUser::class, $log->authenticatable_type);
        $this->assertEquals($user->id, $log->authenticatable_id);
        $this->assertNull($log->logout_at);
        $this->assertSame(1, AuthenticationLog::query()->count());
    }

    public function test_it_records_a_failed_login_without_user()
    {
        $log = app(AuthenticationLogRecorder::class)->recordFailedLogin(null);

        $this->assertNotNull($log);
        $this->assertFalse($log->login_successful);
        $this->assertNull($log->authenticatable_type);
        $this->assertNull($log->authenticatable_id);
    }

    public function test_it_records_logout_on_latest_open_successful_login()
    {
        $user = TestUser::query()->create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'password' => 'secret',
        ]);

        $recorder = app(AuthenticationLogRecorder::class);
        $openLog = $recorder->recordSuccessfulLogin($user);

        $closed = $recorder->recordLogout($user);

        $this->assertNotNull($closed);
        $this->assertEquals($openLog->id, $closed->id);
        $this->assertNotNull($closed->fresh()->logout_at);
    }

    public function test_auth_events_are_recorded_through_listeners()
    {
        $user = TestUser::query()->create([
            'name' => 'Carol',
            'email' => 'carol@example.com',
            'password' => 'secret',
        ]);

        Event::dispatch(new Login('web', $user, false));
        Event::dispatch(new Failed('web', null, ['email' => 'nobody@example.com']));
        Event::dispatch(new Logout('web', $user));

        $this->assertSame(2, AuthenticationLog::query()->count());
        $this->assertSame(1, AuthenticationLog::query()->where('login_successful', true)->whereNotNull('logout_at')->count());
        $this->assertSame(1, AuthenticationLog::query()->where('login_successful', false)->count());
    }
}
