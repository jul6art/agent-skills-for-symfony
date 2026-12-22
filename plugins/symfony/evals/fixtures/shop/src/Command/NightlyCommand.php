<?php

declare(strict_types=1);

namespace App\Command;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('app:nightly', 'Nightly housekeeping')]
final readonly class NightlyCommand
{
    public function __construct(private Connection $connection)
    {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $this->connection->executeStatement('UPDATE customer SET seg_cd = \'dormant\' WHERE id NOT IN (SELECT customer_id FROM shop_order WHERE placed_at > :since)', ['since' => date('Y-m-d', strtotime('-1 year'))]);
        $this->connection->executeStatement('UPDATE shop_order SET arc_ind = 1 WHERE total = 0');
        $io->success('Done.');

        return Command::SUCCESS;
    }
}
