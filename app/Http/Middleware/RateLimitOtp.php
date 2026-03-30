<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\RateLimiter;

class RateLimitOtp
{
    public function handle($request, Closure $next)
    {
        $key = 'otp:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 10)) {
            return back()->withErrors([
                'phone' => 'تم تجاوز عدد المحاولات، حاول لاحقًا'
            ]);
        }

        RateLimiter::hit($key, 60);

        return $next($request);
    }
}
