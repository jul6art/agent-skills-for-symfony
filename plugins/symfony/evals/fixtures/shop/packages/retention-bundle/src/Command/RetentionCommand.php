<?php

declare(strict_types=1);

namespace Acme\RetentionBundle\Command;

use Acme\RetentionBundle\Retention;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('acme:retention:apply', 'Applies the retention rules')]
final readonly class RetentionCommand
{
    public function __construct(private Retention $retention)
    {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $io->success($this->retention->apply().' row(s).');

        return 0;
    }
}
