<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAdminToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('Authorization') ?? $request->input('token');
        
        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Authentication token is required'
            ], 401);
        }

        // Remove 'Bearer ' prefix if present
        $token = str_replace('Bearer ', '', $token);

        // Extract admin ID from token (last character)
        $id = substr($token, -1);
        
        $admin = Admin::where('id', $id)->first();

        if (!$admin || $admin->token !== $token) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired token. Please login again.'
            ], 401);
        }

        // Check if admin is head_admin
        if ($admin->role !== 'head_admin') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized. Only head admins can perform this action.'
            ], 403);
        }

        // Attach admin to request
        $request->merge(['authenticated_admin' => $admin]);

        return $next($request);
    }
}
