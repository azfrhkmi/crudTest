<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ActivityLog;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // We want to log state-changing requests or important auth routes
        if ($request->method() !== 'GET' || $request->routeIs('login') || $request->routeIs('logout')) {
            
            // Skip the noise of strictly loading views under GET
            if ($request->method() === 'GET' && !$request->routeIs('logout')) {
                 return $response;
            }

            $actionSummary = $this->determineAction($request);

            ActivityLog::create([
                'user_id' => auth()->check() ? auth()->id() : null,
                'method' => $request->method(),
                'url' => substr($request->path(), 0, 255),
                'action_summary' => $actionSummary,
                'ip_address' => $request->ip(),
                'status_code' => $response->getStatusCode(),
            ]);
        }

        return $response;
    }

    private function determineAction(Request $request): string
    {
        if ($request->routeIs('login')) return 'Login Attempt';
        if ($request->routeIs('logout')) return 'Logout';
        if ($request->routeIs('register')) return 'Account Registration';
        if ($request->routeIs('client.products.store')) return 'Created Product';
        if ($request->routeIs('customer.products.buy')) return 'Purchased Product';
        if ($request->routeIs('superadmin.admins.update')) return 'Updated Admin Account';
        if ($request->routeIs('superadmin.admins.destroy')) return 'Deleted Admin Account';
        if ($request->routeIs('admin.clients.store')) return 'Created Client Account';
        if ($request->routeIs('admin.clients.update')) return 'Updated Client Account';
        if ($request->routeIs('admin.clients.destroy')) return 'Deleted Client Account';
        if ($request->routeIs('profile.update')) return 'Updated Profile';
        if ($request->routeIs('developer.updateAd')) return 'Updated Global Ad';

        return 'Generic System Action';
    }
}
