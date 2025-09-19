<?php

namespace App\Services;

use App\Models\Pacar;
use App\Repositories\PacarRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class PacarService
{
    protected $pacarRepository;

    public function __construct(PacarRepositoryInterface $pacarRepository)
    {
        $this->pacarRepository = $pacarRepository;
    }

    public function getAllWithCategories()
    {
        return $this->pacarRepository->getAllWithCategories();
    }

    public function getAllWithTags()
    {
        return $this->pacarRepository->getAllWithTags();
    }

    public function searchPacars(string $keyword)
    {
        return $this->pacarRepository->searchByKeywords($keyword);
    }

    public function getAllPacars($keyword = null)
    {
        $query = Pacar::with(['categories', 'user']);

        if ($keyword) {
            $query->where('name', 'like', '%' . $keyword . '%');
        }

        return $query->latest()->get();
    }

    public function getPacarWithCategories(int $pacarId)
    {
        return Pacar::with('categories')->findOrFail($pacarId);
    }

   public function getPacarsByCategorySlug(?string $slug, string $search = '', $perPage = 8, $genderId = null)
    {
        return $this->pacarRepository->getPacarsByCategorySlug($slug, $search, $perPage, $genderId);
    }


    public function getPacarWithTags(int $pacarId)
    {
        return Pacar::with('tags')->findOrFail($pacarId);
    }

    public function assignCategories(Pacar $pacar, array $categoryIds): void
    {
        $pacar->categories()->sync($categoryIds); 
    }

    public function getTestimonials(Pacar $pacar)
    {
        return $pacar->testimonials()->get();
    }

    // Metode lain bisa ditambahkan sesuai kebutuhan
}
