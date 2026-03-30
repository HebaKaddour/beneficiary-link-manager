<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOtpVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  //  public function handleold(Request $request, Closure $next): Response
  //  {
    //        if (! session('otp_verified')) {

      //      session([
        //        'otp_redirect_to' => $request->fullUrl()
         //   ]);

           // return redirect()->route('otp.form');
       // }

        //return $next($request);
  //  }

    public function handle(Request $request, Closure $next)
{
    if (!session('otp_verified')) {
        session(['otp_redirect_to' => $request->fullUrl()]);
        return redirect()->route('otp.form');
    }

    return $next($request);
}

}
