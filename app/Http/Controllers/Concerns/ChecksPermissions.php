<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Routing\Controllers\Middleware;

trait ChecksPermissions
{
    /**
     * Builds "can:<permission>" middleware for specific controller methods.
     *
     * @param  array<string, list<string>>  $map  permission => controller methods
     * @return list<Middleware>
     */
    protected static function permissions(array $map): array
    {
        $middleware = [];

        foreach ($map as $permission => $methods) {
            $middleware[] = new Middleware('can:'.$permission, only: $methods);
        }

        return $middleware;
    }
}
