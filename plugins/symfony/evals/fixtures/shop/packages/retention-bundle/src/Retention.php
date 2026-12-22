<?php

declare(strict_types=1);

namespace Acme\RetentionBundle;

use Acme\RetentionBundle\Attribute\Retained;
use Doctrine\ORM\EntityManagerInterface;

final readonly class Retention
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function apply(): int
    {
        $count = 0;
        foreach ($this->entityManager->getMetadataFactory()->getAllMetadata() as $metadata) {
            foreach ($metadata->getReflectionClass()->getAttributes(Retained::class) as $attribute) {
                $retained = $attribute->newInstance();
                $count += $this->entityManager->createQueryBuilder()
                    ->update($metadata->getName(), 'e')
                    ->set('e.'.$retained->flag, 'true')
                    ->where('e.placedAt < :limit')
                    ->setParameter('limit', new \DateTimeImmutable("-{$retained->years} years"))
                    ->getQuery()
                    ->execute();
            }
        }

        return $count;
    }
}
