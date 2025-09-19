<?php

namespace App\Repositories;

use Illuminate\Support\Collection;

interface PacarRepositoryInterface
{
    public function searchByKeywords(string $keyword);

    public function getAllWithCategories(): Collection;

    public function getAllWithTags(): Collection;
    
    public function getPacarsByCategorySlug(?string $slug);

}