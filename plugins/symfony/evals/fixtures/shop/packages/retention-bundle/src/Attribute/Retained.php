<?php

declare(strict_types=1);

namespace Acme\RetentionBundle\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final readonly class Retained
{
    public function __construct(public int $years, public string $flag = 'archived')
    {
    }
}
