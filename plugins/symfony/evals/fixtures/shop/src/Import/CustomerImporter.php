<?php

declare(strict_types=1);

namespace App\Import;

use App\Entity\Customer;
use App\Repository\CustomerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\Yaml\Yaml;

final readonly class CustomerImporter
{
    public function __construct(
        private CustomerRepository $customers,
        private EntityManagerInterface $entityManager,
        private PropertyAccessorInterface $accessor,
        private string $mappingFile,
    ) {
    }

    /**
     * @param iterable<array<string, string>> $rows
     */
    public function import(iterable $rows): void
    {
        $mapping = Yaml::parseFile($this->mappingFile);

        foreach ($rows as $row) {
            $customer = $this->customers->findOneBy(['email' => $row['E-mail']]) ?? new Customer();
            foreach ($mapping as $header => $property) {
                $this->accessor->setValue($customer, $property, $row[$header]);
            }
            $this->entityManager->persist($customer);
        }

        $this->entityManager->flush();
    }
}
