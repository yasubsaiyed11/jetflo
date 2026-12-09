<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class RoleCheck
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $u = $request->user();
        if (!$u || !$u->is_active) return redirect()->route('login');
        if ($roles !== ['any'] && !in_array($u->role, $roles)) abort(403);
        return $next($request);
    }
}
