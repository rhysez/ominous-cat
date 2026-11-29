<?php

namespace App\EventListener;

use App\Repository\PostRepository;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Twig\Environment;

final class TwigEventListener
{
    public function __construct(
        private Environment $twig,
        private PostRepository $postRepository,
    ) {
    }

    #[AsEventListener]
    public function onControllerEvent(ControllerEvent $event): void
    {
        $this->twig->addGlobal('posts', $this->postRepository->findAll());
    }
}
