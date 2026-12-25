<?php
namespace App\Http\Middleware;
class Role {
    public function handle($r, \Closure $next, string ...$roles) {
        abort_unless(in_array($r->user()->role, $roles), 403);
        return $next($r);
    }
}
