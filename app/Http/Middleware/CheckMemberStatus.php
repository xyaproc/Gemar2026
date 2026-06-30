<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMemberStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Bypass check if not authenticated (auth middleware handles login redirect)
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        // 2. Bypass check for administrative roles so they can access dashboard or test views
        if ($user->hasAnyRole(['Super Admin', 'Content Admin', 'Event Admin', 'Donation Admin'])) {
            return $next($request);
        }

        $member = $user->member;

        // 3. If no member profile exists
        if (!$member) {
            // Only allow access to the member registration route and its submission
            if (!$request->routeIs('member.register') && !$request->routeIs('member.register.store')) {
                return redirect()->route('member.register');
            }
            return $next($request);
        }

        // 4. If status is pending
        if ($member->status === 'pending') {
            if (!$request->routeIs('member.status')) {
                return redirect()->route('member.status');
            }
            return $next($request);
        }

        // 5. If status is rejected
        if ($member->status === 'rejected') {
            // Allow accessing status to see reason, or register form to re-apply
            if (!$request->routeIs('member.status') && !$request->routeIs('member.register') && !$request->routeIs('member.register.store')) {
                return redirect()->route('member.status');
            }
            return $next($request);
        }

        // 6. If status is approved
        if ($member->status === 'approved') {
            // Prevent approved members from visiting registration or status pages
            if ($request->routeIs('member.register') || $request->routeIs('member.status')) {
                return redirect()->route('member.dashboard');
            }
            return $next($request);
        }

        return $next($request);
    }
}
