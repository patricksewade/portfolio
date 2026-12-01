<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\PortfolioProfileProvider;
use PHPUnit\Framework\TestCase;

final class PortfolioProfileProviderTest extends TestCase
{
    public function testLoadsValidPortfolioProfileWithoutPrivateOrForbiddenData(): void
    {
        $path = \dirname(__DIR__, 2).'/config/data/portfolio_profile.json';
        $provider = new PortfolioProfileProvider($path);

        $dto = $provider->getProfile();

        self::assertSame('Ernest Patrick SEWADE', $dto->profile['full_name']);
        self::assertStringContainsString('CDI', $dto->profile['availability']);
        self::assertCount(2, $dto->kpis);
        self::assertSame('8+', $dto->kpis[0]['value']);
        self::assertSame('80+', $dto->kpis[1]['value']);
        self::assertCount(7, $dto->skills);
        self::assertCount(3, $dto->experiences);
        self::assertStringContainsString('Kalagane', $dto->experiences[0]['company']);
        self::assertStringContainsString('19 mois cumulés', $dto->experiences[2]['period']);
        self::assertCount(3, $dto->educations);
        self::assertCount(3, $dto->certifications);

        $raw = file_get_contents($path);
        self::assertIsString($raw);
        self::assertDoesNotMatchRegularExpression('/\bfreelance\b/i', $raw);
        self::assertDoesNotMatchRegularExpression('/\b93400\b|Saint-Ouen|KLG Consulting|McDonald/i', $raw);
    }

    public function testThrowsRuntimeExceptionWhenFileIsMissing(): void
    {
        $provider = new PortfolioProfileProvider(sys_get_temp_dir().'/missing_portfolio_profile_'.uniqid('', true).'.json');

        $this->expectException(\RuntimeException::class);
        $provider->getProfile();
    }

    public function testThrowsJsonExceptionWhenFileIsMalformed(): void
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'portfolio_bad_');
        self::assertIsString($tmpFile);
        file_put_contents($tmpFile, '{invalid json');

        try {
            $provider = new PortfolioProfileProvider($tmpFile);
            $this->expectException(\JsonException::class);
            $provider->getProfile();
        } finally {
            if (is_file($tmpFile)) {
                unlink($tmpFile);
            }
        }
    }
}
