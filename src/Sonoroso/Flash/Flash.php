<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Flash;

use Codebulous\SonorosoCore\Flash\Enum\FlashStatus;
use Codebulous\SonorosoCore\Global\GlobalHandler;

class Flash implements FlashInterface
{
    protected const FLASH_KEY = 'flash_messages';

    /**
     * @inheritDoc
     */
    public static function add(string $message, FlashStatus $type = FlashStatus::SUCCESS): void
    {
        $session = GlobalHandler::get('global_session');

        if (!$session->has(static::FLASH_KEY)) {
            $session->set(static::FLASH_KEY, []);
        }

        $session->setArr(static::FLASH_KEY, ['message' => $message, 'type' => $type]);
    }

    /**
     * @inheritDoc
     */
    public static function get(): void
    {
        $session = GlobalHandler::get('global_session');
        $session->flush(static::FLASH_KEY);
    }
}