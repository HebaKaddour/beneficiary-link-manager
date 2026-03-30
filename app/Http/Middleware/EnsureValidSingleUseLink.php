<?php
namespace App\Http\Middleware;

use Closure;
use App\Models\Link;
use Illuminate\Http\Request;
use App\Enums\Link\LinkErrorReason;
use App\Exceptions\InvalidLinkException;

class EnsureValidSingleUseLink
{
    public function handle(Request $request, Closure $next)
{
    $token = $request->route('token');

    $link = Link::where('token', $token)->firstOrFail();

if ($link->used_at) {
    throw new InvalidLinkException(LinkErrorReason::USED);
}

    if ($link->expires_at && now()->greaterThan($link->expires_at)) {
       throw new InvalidLinkException(LinkErrorReason::EXPIRED);
    }

    return $next($request);
}

}
