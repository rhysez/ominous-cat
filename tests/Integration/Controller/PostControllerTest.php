<?php

namespace App\Tests\Integration\Controller;

use App\Factory\PostFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class PostControllerTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    public function testPostsPageTheExpectedBaseHtml(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/posts');
        $headers = $crawler->filter('h2')->each(
            static fn ($node) => trim($node->text())
        );

        $this->assertResponseIsSuccessful();
        $this->assertContains('Posts', $headers);
    }

    public function testHomePageDisplaysTheExpectedPosts(): void
    {
        $client = static::createClient();
        PostFactory::createOne([
            'title' => 'Post 1',
        ]);
        PostFactory::createOne([
            'title' => 'Post 2',
            'publishedAt' => null,
        ]);

        $crawler = $client->request('GET', '/posts');
        $titles = $crawler->filter('h4')->each(
            static fn ($node) => trim($node->text())
        );

        $this->assertResponseIsSuccessful();
        $this->assertContains('Post 1', $titles);
        $this->assertNotContains('Post 2', $titles);
    }
}
