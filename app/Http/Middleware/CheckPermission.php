<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            AuditLog::create([
            'user_id' => $user->id,
            'action' => 'UNAUTHORIZED_ACCESS',
            'module' => 'Security',
            'description' => "User {$user->name} ({$user->role}) denied '{$permission}' on {$request->method()} {$request->path()}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated.'
            ], 401);
        }

        // Super Admin retains full administrative access
        if ($user->role === 'Super Admin') {
            return $next($request);
        }

        // Check if user has the requested permission
        if ($user->hasPermission($permission)) {
            return $next($request);
        }

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'UNAUTHORIZED_ACCESS',
            'module' => 'Security',
            'description' => "User {$user->name} ({$user->role}) denied '{$permission}' on {$request->method()} {$request->path()}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'status' => 'error',
            'message' => "Access denied. You do not possess the required permission: '{$permission}' to perform this action.",
            'required_permission' => $permission,
            'user_role' => $user->role,
        ], 403);
    }
}
