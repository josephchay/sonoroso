<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Base\View;

use Twig\Environment;
use Twig\FileSystemLoader;
use Twig\Extensions\DebugExtension;

class BaseView
{
    /**
     *
     *
     * @param string $template The UI view template
     * @param array $context The key-value pairs variables to be passed and displayed in the template.
     * @return void
     */
    public function getTemplate(string $template, array $context = [])
    {
        static $twig;
        if ($twig === null) {
            $loader = new FileSystemLoader('templates', TEMPLATES_PATH);
            $twig = new Environment($loader, []);
            $twig->addExtension(new DebugExtension());
            $twig->addExtension(new TwigExtension());
        }

        return $twig->render($template, $context);
    }
}