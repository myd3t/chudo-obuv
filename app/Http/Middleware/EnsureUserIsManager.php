<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsManager
{
    public function handle(Request $request, Closure $next): Response
    {
        // Роль: менеджер/админ
        if (! $request->user()?->canManageOrders()) {
            abort(403, 'Доступ разрешён только менеджеру или администратору.');
        }

        return $next($request);
    }
}
