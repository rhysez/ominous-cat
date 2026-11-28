<?php

namespace App\Controller;

use App\Entity\Post;
use App\Repository\PostRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Twig\Environment;

final class PostController extends AbstractController
{
    #[Route('/', name: 'app_post_index')]
    public function index(
        Environment $twig,
        PostRepository $postRepository,
        #[MapQueryParameter(options: ['min_range' => 0])] int $offset = 0
    ): Response
    {
        $paginator = $postRepository->getPostPaginator($offset);

        return new Response($twig->render('post/index.html.twig', [
            'posts' => $paginator,
            'previous' => $offset - PostRepository::POSTS_PER_PAGE,
            'next' => min(count($paginator), $offset + PostRepository::POSTS_PER_PAGE),
        ]));
    }

    #[Route('/post/{slug}', name: 'app_post_show')]
    public function show(Environment $twig, #[MapEntity(mapping: ['slug' => 'slug'])] Post $post): Response
    {
        return new Response($twig->render('post/show.html.twig', [
            'post' => $post,
        ]));
    }
}
