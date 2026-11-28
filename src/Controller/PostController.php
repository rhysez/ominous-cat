<?php

namespace App\Controller;

use App\Entity\Post;
use App\Repository\PostRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Twig\Environment;

final class PostController extends AbstractController
{
    #[Route('/', name: 'app_post_index')]
    public function index(Environment $twig, PostRepository $postRepository): Response
    {
        return new Response($twig->render('post/index.html.twig', [
            'posts' => $postRepository->findAll(),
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
