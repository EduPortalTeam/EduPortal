<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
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
        $this->configureRateLimiting();
    }

    /**
     * Rate limiter used by the public contact form (middleware "throttle:contact").
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('contact', function (Request $request) {
            $key = $request->user()?->getAuthIdentifier() ?? $request->ip();

            $tooMany = function (Request $request, array $headers) {
                $message = 'Too many messages sent. Please wait a little while before trying again.';

                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $message], 429, $headers);
                }

                return redirect()->to(url('/').'#contact')
                    ->with('contact_error', $message)
                    ->withInput($request->except('form_token', 'website'));
            };

            $limits = [
                Limit::perMinute((int) config('contact.rate_limit.per_minute'))
                    ->by('contact:minute:'.$key)->response($tooMany),
                Limit::perHour((int) config('contact.rate_limit.per_hour'))
                    ->by('contact:hour:'.$key)->response($tooMany),
            ];

            // Stops one address being flooded from many IPs.
            if (is_string($request->input('email')) && $request->input('email') !== '') {
                $limits[] = Limit::perDay((int) config('contact.rate_limit.per_email_per_day'))
                    ->by('contact:email:'.sha1(strtolower(trim($request->input('email')))))
                    ->response($tooMany);
            }

            return $limits;
        });
    }
}
