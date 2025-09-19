<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\Pacar;
use Illuminate\Support\Collection;

class PacarRepository implements PacarRepositoryInterface
{
    public function searchByKeywords(string $keyword)
    {
        return Pacar::where('name', 'like', "%{$keyword}%")
                    ->paginate(12)
                    ->withQueryString(); // biar pagination tetap bawa query search di URL
    }

    public function getAllWithCategories(): Collection
    {
        return Category::orderBy('name')->get();
    }

    public function getAllWithTags(): Collection
    {
        return Pacar::with('tags')->get();
    }

    public function getPacarsByCategorySlug(?string $slug, string $search = '', $perPage = 8, $genderId = null)
    {
        $query = Pacar::with(['user', 'categories']);

        if ($slug) {
            $query->whereHas('categories', function ($q) use ($slug) {
                $q->where('slug', $slug);
            });
        }

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($genderId) {
            $query->whereHas('user.profile', function($q) use ($genderId) {
                $q->where('gender_id', $genderId);
            });
        }

        return $query->latest()->paginate($perPage);
    }



}