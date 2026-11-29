<?php

namespace App\EventListener;

use App\Repository\PostRepositoryInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Twig\Environment;

final class TwigEventListener
{
    public function __construct(
        private Environment $twig,
        private PostRepositoryInterface $postRepository,
    ) {
    }

    #[AsEventListener]
    public function onControllerEvent(ControllerEvent $event): void
    {
        $this->twig->addGlobal('posts', $this->postRepository->findAll());
    }
}
