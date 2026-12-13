<?php

declare(strict_types=1);

/**
 * @author Weleny Santos <welenysantos@gmail.com>
 * @package Lumynus\Framework
 */

namespace Lumynus\Framework;

use Lumynus\Framework\LumaClasses;

/**
 * Writes files atomically through a unique temporary file.
 */
final class AtomicWriter extends LumaClasses
{
    private const ATTEMPTS = 5;

    private const DELAY_MICROSECONDS = 20000;

    /**
     * Replaces the target file with the given content.
     *
     * On Windows, rename() fails while another process holds the target open,
     * so the operation is retried before giving up. The previous content is
     * preserved and the temporary file is removed on failure.
     *
     * @param string $path Target file path
     * @param string $content Content to write
     *
     * @return bool True on success, false on failure
     */
    public static function write(string $path, string $content): bool
    {
        $tmpPath = $path . '.' . uniqid('', true) . '.tmp';

        if (@file_put_contents($tmpPath, $content, LOCK_EX) !== strlen($content)) {
            @unlink($tmpPath);
            return false;
        }

        for ($attempt = 1; $attempt <= self::ATTEMPTS; $attempt++) {
            if (@rename($tmpPath, $path)) {
                return true;
            }

            if ($attempt < self::ATTEMPTS) {
                usleep(self::DELAY_MICROSECONDS * $attempt);
            }
        }

        @unlink($tmpPath);
        return false;
    }
}
