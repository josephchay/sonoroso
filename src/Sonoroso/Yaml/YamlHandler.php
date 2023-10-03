<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Yaml;

use Codebulous\SonorosoCore\Base\Exception\BaseException;
use Symfony\Component\Yaml\Yaml;

class YamlHandler
{
    private function existsFile(string $fileName): bool
    {
        return file_exists($fileName);
    }

    public function get(string $file): mixed
    {
        foreach (glob(CONFIG_PATH . DS . '*.yaml') as $loopFile) {
            if ($this->existsFile($loopFile)) {
                $parts = parse_url($loopFile);
                $path = $parts['path'];

                if (str_contains($path, $file)) {
                    return Yaml::parseFile($file);
                }
            }
        }
    }

    public static function file(string $file)
    {
        return (new static())->get($file);
    }
}