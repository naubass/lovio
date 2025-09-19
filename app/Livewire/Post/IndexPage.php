<?php

namespace App\Livewire\Post;

use App\Models\Gender;
use App\Models\Pacar;
use Livewire\Component;
use Livewire\WithPagination;
use App\Services\PacarService;
use Illuminate\Support\Facades\Auth;

class IndexPage extends Component
{
    use WithPagination;

    public $categorySlug = null;
    public $search = '';
    public $allCategories = [];

    protected $pacarService;

    protected $queryString = [
        'categorySlug' => ['except' => null],
        'search' => ['except' => ''],
    ];
 
    public function boot(PacarService $pacarService)
    {
        $this->pacarService = $pacarService;
    }

    public function mount()
    {
        $this->allCategories = $this->pacarService->getAllWithCategories();
    }

    public function searchPacars()
    {
        $this->resetPage();
    }

    public function updatedCategorySlug()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $userGenderId = Auth::user()->profile?->gender_id;

        $targetGender = null;

        if ($userGenderId == 1) {
            $targetGender = 2;
        } elseif ($userGenderId == 2) {
            $targetGender = 1;
        }

        $pacars = $this->pacarService->getPacarsByCategorySlug($this->categorySlug, $this->search, 8, $targetGender);

        return view('livewire.post.index-page', [
            'pacars' => $pacars,
        ])->layout('post.layouts.app'); 
    }
}


