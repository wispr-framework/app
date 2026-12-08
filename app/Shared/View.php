<?php

declare(strict_types=1);

namespace App\Shared;

/**
 * The app's view, one class, no facade.
 *
 * Latte escapes every echo by default, so a template cannot forget it. The
 * kernel ships no template engine: this file exists because this app chose one.
 */
final class View
{
    private ?\Latte\Engine $latte = null;

    /**
     * @param string               $template path under app/, without the extension
     * @param array<string, mixed> $data
     */
    public function render(string $template, array $data = []): string
    {
        return $this->engine()->renderToString(dirname(__DIR__) . '/' . $template . '.latte', $data);
    }

    private function engine(): \Latte\Engine
    {
        if ($this->latte === null) {
            $this->latte = new \Latte\Engine();
            $this->latte->setTempDirectory(sys_get_temp_dir() . '/wispr-reference-latte');
        }

        return $this->latte;
    }
}
