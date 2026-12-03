<?php

declare(strict_types=1);

namespace UniversityOfAdelaide\ShepherdDrupalScaffold\tasks;

/**
 * Remove every match of a regular expression from a file.
 *
 * The file is only rewritten when something matched, so running this
 * repeatedly is safe and leaves the file's timestamp alone.
 */
class RemoveFromFile implements TaskInterface
{
    protected string $filePath;
    protected string $pattern;

    public function __construct(string $filePath, string $pattern)
    {
        $this->filePath = $filePath;
        $this->pattern = $pattern;
    }

    public function execute(): void
    {
        if (!\is_file($this->filePath)) {
            return;
        }

        $contents = \file_get_contents($this->filePath);
        $updated = \preg_replace($this->pattern, '', $contents);

        if (null !== $updated && $updated !== $contents) {
            \file_put_contents($this->filePath, $updated);
        }
    }
}
