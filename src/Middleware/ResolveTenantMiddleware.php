<?php

namespace Yamdev07\TenantResolver\Middleware;

use Closure;
use Illuminate\Http\Request;
use Yamdev07\TenantResolver\TenantResolver;

class ResolveTenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param TenantResolver $tenantResolver
     * @return mixed
     */
    public function handle(Request $request, Closure $next, TenantResolver $tenantResolver): mixed
    {
        $tenant = $tenantResolver->resolve($request);

        // Optionally, you can add the tenant to the request
        $request->attributes->set('tenant', $tenant);

        // You could also throw an exception if tenant is required but not found
        // if (!$tenant) {
        //     abort(400, 'Tenant identifier is required.');
        // }

        return $next($request);
    }
}
