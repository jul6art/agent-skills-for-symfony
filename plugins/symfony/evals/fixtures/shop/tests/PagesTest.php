<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PagesTest extends WebTestCase
{
    #[TestWith(['/'])]
    #[TestWith(['/terms'])]
    #[TestWith(['/about'])]
    public function testPageIsPublic(string $url): void
    {
        self::createClient()->request('GET', $url);

        self::assertResponseIsSuccessful();
    }
}
