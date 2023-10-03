<?php

namespace Codebulous\SonorosoCore\Flash\Enum;

enum FlashStatus: string
{
    case SUCCESS = 'success';
    case WARNING = 'warning';
    case DANGER = 'danger';
    case INFO = 'info';
}