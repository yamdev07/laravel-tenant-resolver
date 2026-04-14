<?php

namespace Yamdev07\TenantResolver;

use Illuminate\Http\Request;
use InvalidArgumentException;

class TenantResolver
{
    /**
     * The driver to use for tenant resolution.
     *
     * @var string
     */
    protected string $driver;

    /**
     * The header name to use for tenant resolution.
     *
     * @var string
     */
    protected string $headerName;

    /**
     * The custom resolver class name.
     *
     * @var string|null
     */
    protected ?string $customResolver;

    /**
     * The current tenant identifier.
     *
     * @var string|null
     */
    protected ?string $currentTenant = null;

    /**
     * Create a new TenantResolver instance.
     *
     * @param string $driver
     * @param string $headerName
     * @param string|null $customResolver
     */
    public function __construct(string $driver = 'subdomain', string $headerName = 'X-Tenant-ID', ?string $customResolver = null)
    {
        $this->driver = $driver;
        $this->headerName = $headerName;
        $this->customResolver = $customResolver;
    }

    /**
     * Resolve the tenant from the request.
     *
     * @param Request $request
     * @return string|null
     */
    public function resolve(Request $request): ?string
    {
        $tenant = match ($this->driver) {
            'subdomain' => $this->resolveFromSubdomain($request),
            'header' => $this->resolveFromHeader($request),
            'custom' => $this->resolveFromCustom($request),
            default => throw new InvalidArgumentException("Tenant driver [{$this->driver}] is not supported."),
        };

        $this->currentTenant = $tenant;

        return $tenant;
    }

    /**
     * Resolve tenant from subdomain.
     *
     * @param Request $request
     * @return string|null
     */
    protected function resolveFromSubdomain(Request $request): ?string
    {
        $host = $request->getHost();
        $parts = explode('.', $host);

        // If we have a subdomain (e.g., tenant.example.com)
        if (count($parts) >= 3) {
            return $parts[0];
        }

        return null;
    }

    /**
     * Resolve tenant from header.
     *
     * @param Request $request
     * @return string|null
     */
    protected function resolveFromHeader(Request $request): ?string
    {
        return $request->header($this->headerName);
    }

    /**
     * Resolve tenant from custom resolver.
     *
     * @param Request $request
     * @return string|null
     */
    protected function resolveFromCustom(Request $request): ?string
    {
        if ($this->customResolver && class_exists($this->customResolver)) {
            $resolver = app($this->customResolver);
            
            if (method_exists($resolver, 'resolve')) {
                return $resolver->resolve($request);
            }
        }

        return null;
    }

    /**
     * Get the current tenant.
     *
     * @return string|null
     */
    public function getCurrentTenant(): ?string
    {
        return $this->currentTenant;
    }

    /**
     * Set the current tenant.
     *
     * @param string|null $tenant
     * @return void
     */
    public function setCurrentTenant(?string $tenant): void
    {
        $this->currentTenant = $tenant;
    }

    /**
     * Get the driver.
     *
     * @return string
     */
    public function getDriver(): string
    {
        return $this->driver;
    }

    /**
     * Get the header name.
     *
     * @return string
     */
    public function getHeaderName(): string
    {
        return $this->headerName;
    }
}
