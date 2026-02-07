<?php

declare(strict_types=1);

namespace Authensure\Resources;

use Authensure\HttpClient;

abstract class BaseResource
{
    protected HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }
}
