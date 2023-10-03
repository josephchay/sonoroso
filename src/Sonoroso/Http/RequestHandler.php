<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Http;

use Symfony\Component\HttpFoundation\Request;

class RequestHandler
{
    public function handler(): Request
    {
        $request = new Request();
        return $request->createFromGlobals();
    }
}