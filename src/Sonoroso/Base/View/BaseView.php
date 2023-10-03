<?php

declare(strict_types=1);

namespace SonorosoCore\Base\View;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\Extension\DebugExtension;

class BaseView
{
    /**
     * Retrieves the contents of a view template using Twig.
     *
     * @param string $template The UI view template
     * @param array $context The key-value pairs variables to be passed and displayed in the template.
     * @return string
     */
    public function getTemplate(string $template, array $context = []): string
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