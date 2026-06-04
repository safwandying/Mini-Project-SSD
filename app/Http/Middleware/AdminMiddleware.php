<?php
namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** OWASP ASVS V4 - RBAC enforcement | SSDF PW.5 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) return redirect()->route('login');
        $user = Auth::user();
        if ($user->role !== 'admin') {
            AuditLog::record('unauthorized_access',
                "Non-admin user [{$user->id}] attempted: {$request->path()}", $user->id);
            abort(403, 'Access denied.');
        }
        return $next($request);
    }
}
