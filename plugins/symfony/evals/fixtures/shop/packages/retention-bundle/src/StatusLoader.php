<?php

declare(strict_types=1);

namespace Acme\RetentionBundle;

use Symfony\Bundle\FrameworkBundle\Routing\RouteLoaderInterface;
use Symfony\Component\Routing\RouteCollection;

final class StatusLoader implements RouteLoaderInterface
{
    public function __invoke(): RouteCollection
    {
        return new RouteCollection();
    }
}
