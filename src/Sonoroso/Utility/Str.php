<?php

namespace Codebulous\SonorosoCore\Utility;

class Str
{
    public static function studly(string $string): string
    {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $string)));
    }

    public static function camel(string $string): string
    {
        return \lcfirst(self::studly($string));
    }
}
