<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Base\Controller;

use Codebulous\SonorosoCore\Base\Exception\BaseLogicException;
use Codebulous\SonorosoCore\Base\View\BaseView;

class BaseController
{
    private Object $twig;

    public function __construct(protected array $routeParams)
    {
        $this->twig = new BaseView();
    }

    public function render(string $template, array $context = [])
    {
        if ($this->twig === null) {
            throw new BaseLogicException("Twig bundle not installed or not available. Unable to render");
        }

        return $this->twig->getTemplate($template, $context);
    }
}