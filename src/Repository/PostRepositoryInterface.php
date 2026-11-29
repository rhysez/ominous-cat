<?php

namespace App\Repository;

use App\Entity\Post;

interface PostRepositoryInterface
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
