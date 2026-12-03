<?php

declare(strict_types=1);

namespace UniversityOfAdelaide\ShepherdDrupalScaffold\actions;

use Composer\Script\Event;
use Symfony\Component\Filesystem\Filesystem;
use UniversityOfAdelaide\ShepherdDrupalScaffold\ScaffoldTrait;
use UniversityOfAdelaide\ShepherdDrupalScaffold\tasks\RemoveFromFile;

/**
 * Remove the mod_php settings block from the scaffolded .htaccess.
 *
 * Drupal core's .htaccess sets `php_value zend.assertions 0` (older versions:
 * `assert.active 0`). When php.ini sets zend.assertions to -1, as production
 * images do, PHP logs a warning on every request because assertions can only
 * be fully enabled or disabled in php.ini. PHP settings are managed by the
 * Shepherd images instead.
 *
 * This must run after drupal/core-composer-scaffold has written .htaccess.
 */
final class HtaccessPhpSettings implements ActionInterface
{
    use ScaffoldTrait;

    /**
     * Matches the comment block and <IfModule mod_php.c> section, and the
     * blank line that follows it.
     */
    public const PATTERN = '/^# (?:PHP settings that|Most of the following PHP settings)[^\n]*\n(?:#[^\n]*\n)*<IfModule mod_php\d?\.c>\n.*?^<\/IfModule>\n\n?/ms';

    public function onEvent(Event $event): void
    {
        $event->getIO()->write('Removing PHP settings from .htaccess.');

        foreach (static::tasks($this->filesystem, $this->getDrupalRootPath()) as $task) {
            $task->execute();
        }
    }

    /**
     * @return \UniversityOfAdelaide\ShepherdDrupalScaffold\tasks\RemoveFromFile[]
     */
    public static function tasks(Filesystem $filesystem, string $drupalRootPath): array
    {
        return [new RemoveFromFile($drupalRootPath . '/.htaccess', self::PATTERN)];
    }
}
