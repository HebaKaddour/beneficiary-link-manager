<?php
namespace App\Http\Middleware;

use Closure;

class EnsureOtpSession
{
public function handle($request, Closure $next)
    {
            \Log::info('Checking OTP session', [
            'otp_phone' => session('otp_phone'),
            'otp_verified' => session('otp_verified')
        ]);
        //old:
      //  if (!session('otp_phone') && !session('otp_verified')) {
        //    return redirect()->route('otp.form');
        //}

        if (!session()->has('otp_phone')) {
       return redirect()->route('otp.form');
}


        return $next($request);
    }
}
