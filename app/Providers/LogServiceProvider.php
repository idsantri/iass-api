<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Auth\Notifications\ResetPassword;

class LogServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url') . "/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        if (env('APP_DEBUG')) {
            $log = Log::channel('query');
            $log->info("---------------------------------------------------");
            $log->info(Request()->method() . ': ' . Request()->fullUrl());
            $log->info('Token: ' . Request()->header('Authorization'));
            $log->info('Timestamp+7: ' . date('Y-m-d H:i:s', strtotime('+7 hours')));

            DB::listen(function (QueryExecuted $query) use (&$log) {
                $log->info("Query: $query->sql");
            });
        }
    }
}
