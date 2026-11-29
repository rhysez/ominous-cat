<?php

namespace App\Domain\Repository;

use App\Entity\Post;

interface PostRepository
{
    /**
     * @return Post[]
     */
    public function recent(): array;

    /**
     * @return Post[]
     */
    public function findAll(): array;
}
