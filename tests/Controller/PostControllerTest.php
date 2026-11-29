<?php

namespace App\Tests\Controller;

use App\Factory\PostFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class PostControllerTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    public function testHomePageDisplaysTheExpectedBaseHtml(): void
    {
        $client = static::createClient();

        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Posts');
    }

    public function testHomePageDisplaysTheExpectedPosts(): void
    {
        $client = static::createClient();
        PostFactory::createOne([
            'title' => 'Post 1',
        ]);
        PostFactory::createOne([
            'title' => 'Post 2',
        ]);

        $crawler = $client->request('GET', '/');
        $titles = $crawler->filter('h4')->each(
            static fn ($node) => trim($node->text())
        );

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Posts');
        $this->assertCount(2, $titles);
        $this->assertEqualsCanonicalizing(['Post 1', 'Post 2'], $titles);
    }
}
