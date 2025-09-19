<?php

namespace App\Livewire\Post;

use Livewire\Component;
use App\Services\PacarService;
use Livewire\WithPagination;

class SearchPage extends Component
{
    use WithPagination;

    public $search = '';
    public $categorySlug = null;
    public $confirmedSearch = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'categorySlug' => ['as' => 'categories', 'except' => null],
        'page' => ['except' => 1],
    ];

    protected $rules = [
        'search' => 'nullable|string',
    ];

    protected $pacarService;

    public function mount(PacarService $pacarService)
    {
        $this->pacarService = $pacarService;
        $this->confirmedSearch = $this->search;
    }

    public function updatingCategorySlug()
    {
        $this->resetPage();
    }

    public function searchSubmit()
    {
        $this->resetPage();
        $this->validate();

        $this->confirmedSearch = $this->search;
    }

    public function render()
    {
        $pacars = $this->pacarService->searchPacarsWithCategory(
            $this->confirmedSearch,
            $this->categorySlug,
            4
        );

        return view('livewire.post.search-page', compact('pacars'))
            ->layout('post.layouts.app');
    }
}
