<?php

namespace App\Controller;

use App\Repository\PostRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        PostRepositoryInterface $postRepository,
    ): Response {
        return $this->render('home/index.html.twig', [
            'recent_posts' => $postRepository->recent(),
            'controller_name' => 'HomeController',
        ]);
    }
}
