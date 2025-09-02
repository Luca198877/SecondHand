<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;

class TrustHosts extends Middleware
{

    /**
     * The trusted hosts for the application.
     *
     * @return array|null
     */
    public function hosts(): ?array
    {
        return [
            $this->allSubdomainsOfApplicationUrl(),
        ];
    }
}