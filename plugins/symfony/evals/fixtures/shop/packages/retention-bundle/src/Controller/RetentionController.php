<?php

declare(strict_types=1);

namespace Acme\RetentionBundle\Controller;

use Acme\RetentionBundle\Retention;
use Symfony\Component\HttpFoundation\Response;

final readonly class RetentionController
{
    public function __construct(private Retention $retention)
    {
    }

    public function __invoke(): Response
    {
        return new Response((string) $this->retention->apply());
    }
}
