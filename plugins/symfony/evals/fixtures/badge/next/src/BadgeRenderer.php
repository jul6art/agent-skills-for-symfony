<?php

declare(strict_types=1);

namespace Acme\BadgeBundle;

class BadgeRenderer
{
    public function __construct(private readonly bool $rounded)
    {
    }

    public function render(string $label, string $type = 'info', bool $outline = false): string
    {
        return \sprintf('<span class="%s">%s</span>', $this->classes($type, $outline), htmlspecialchars($label));
    }

    protected function classes(string $type, bool $outline): string
    {
        return 'badge badge-'.($outline ? 'outline-' : '').$type.($this->rounded ? ' badge-rounded' : '');
    }
}
