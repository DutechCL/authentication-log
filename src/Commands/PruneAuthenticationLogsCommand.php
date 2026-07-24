<?php

namespace Twgroup\AuthenticationLog\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Twgroup\AuthenticationLog\Models\AuthenticationLog;

class PruneAuthenticationLogsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'authentication-log:prune
                            {--days= : Number of days to retain (overrides config)}
                            {--dry-run : Show how many records would be deleted without deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete authentication log records older than the configured retention period';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $daysOption = $this->option('days');
        $days = $daysOption !== null && $daysOption !== ''
            ? (int) $daysOption
            : (int) config('authentication-log.retention_days', 90);

        if ($days <= 0) {
            $this->warn('Retention days must be greater than 0. No records were deleted.');

            return 0;
        }

        $cutoff = Carbon::now()->subDays($days);

        $query = AuthenticationLog::query()->where('login_at', '<', $cutoff);
        $count = (clone $query)->count();

        if ($this->option('dry-run')) {
            $this->info("Would delete {$count} authentication log(s) older than {$days} day(s) (before {$cutoff}).");

            return 0;
        }

        $deleted = $query->delete();

        $this->info("Deleted {$deleted} authentication log(s) older than {$days} day(s).");

        return 0;
    }
}
