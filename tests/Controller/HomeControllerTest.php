<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomeControllerTest extends WebTestCase
{
    public function testHomePageIsSuccessful(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Ernest Patrick SEWADE');

        $content = (string) $client->getResponse()->getContent();
        self::assertStringContainsString('Kalagane', $content);
        self::assertStringContainsString('Disponible immédiatement', $content);
        self::assertDoesNotMatchRegularExpression('/\bfreelance\b/i', $content);
    }

    public function testContactFormRenders(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form[action="/contact"]');
    }

    public function testLegalPageReflectsAlwaysdataAndPortfolioActivity(): void
    {
        $client = static::createClient();
        $client->request('GET', '/mentions-legales');

        self::assertResponseIsSuccessful();
        $content = (string) $client->getResponse()->getContent();
        self::assertStringContainsString('ALWAYSDATA (SARL)', $content);
        self::assertStringNotContainsString('ByetHost', $content);
        self::assertStringNotContainsString('Prestation de services', $content);
    }
}
