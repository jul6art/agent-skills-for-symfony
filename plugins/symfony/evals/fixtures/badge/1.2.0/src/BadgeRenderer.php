<?php

declare(strict_types=1);

namespace Acme\BadgeBundle;

class BadgeRenderer
{
    public function __construct(private readonly bool $rounded)
    {
    }

    public function render(string $label, string $type = 'info'): string
    {
        return \sprintf('<span class="%s">%s</span>', $this->cssClass($type), htmlspecialchars($label));
    }

    protected function cssClass(string $type): string
    {
        return 'badge badge-'.$type.($this->rounded ? ' badge-rounded' : '');
    }
}
