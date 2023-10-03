<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Http;

use Symfony\Component\HttpFoundation\Response;

class ResponseHandler
{
    public function handler(): Response
    {
        return new Response();
    }
}