<?php

namespace App\Tests\Integration\Repository;

use App\Entity\Post;
use App\Factory\PostFactory;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class PostRepositoryTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    private PostRepository $postRepository;

    private Post $post1;
    private Post $post2;
    private Post $post3;
    private Post $post4;
    private Post $post5;

    protected function setUp(): void
    {
        $this->postRepository = self::getContainer()->get(PostRepository::class);
        $this->post1 = PostFactory::createOne();
        $this->post2 = PostFactory::createOne();
        $this->post3 = PostFactory::createOne();
        $this->post4 = PostFactory::createOne();
        $this->post5 = PostFactory::createOne([
            'publishedAt' => null,
        ]);
    }

    public function testFindAllReturnsAllPosts(): void
    {
        $posts = $this->postRepository->findAll();

        $this->assertCount(5, $posts);
        $this->assertEqualsCanonicalizing([
            $this->post1,
            $this->post2,
            $this->post3,
            $this->post4,
            $this->post5,
        ], $posts);
    }

    public function testRecentOnlyReturnsTheCorrectNumberOfPosts(): void
    {
        $recents = $this->postRepository->recent();

        $this->assertCount(3, $recents);
        $this->assertEqualsCanonicalizing([
            $this->post1,
            $this->post2,
            $this->post3,
        ], $recents);
    }

    public function testFindAllPublishedOnlyReturnsPublishedPosts(): void
    {
        $publishedPosts = $this->postRepository->findAllPublished();

        $this->assertCount(4, $publishedPosts);
        $this->assertEqualsCanonicalizing([
            $this->post1,
            $this->post2,
            $this->post3,
            $this->post4,
        ], $publishedPosts);
    }

    public function testFindAllDraftOnlyReturnsDraftPosts(): void
    {
        $drafts = $this->postRepository->findAllDraft();

        $this->assertCount(1, $drafts);
        $this->assertEqualsCanonicalizing([
            $this->post5,
        ], $drafts);
    }
}
