<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\Flash;

use Codebulous\SonorosoCore\Flash\Enum\FlashStatus;

interface FlashInterface
{
    /**
     * Adds a flash message to the session
     *
     * @param string $message
     * @param FlashStatus $type The status type of the flash. Defaults to Success.
     * @return void
     */
    public static function add(
        string $message,
        FlashStatus $type = FlashStatus::SUCCESS,
    ): void;

    /**
     * Retrieves the flash message.
     *
     * @return void
     */
    public static function get(): void;
}