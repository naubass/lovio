<?php

namespace App\Livewire\Pacar;

use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class DataCommentPage extends Component
{
    use WithPagination;

    public $user;

    public $searchComment = '';

    // Agar reset halaman saat filter/search berubah
    protected $updatesQueryString = ['searchComment'];

    public function updatingComment()
    {
        $this->resetPage();
    }

    public function applyFilter()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->user = Auth::user();

        if (!$this->user->hasRole('pacar')) {
            abort(403, 'Unauthorized');
        }

        $pacar = $this->user->pacar;

        if (!$pacar) {
            abort(403, 'Tidak ada data pacar');
        }

    }

    public function delete($id)
    {
        $pacar = Auth::user()->pacar;

        $deleteComment = Comment::where('id', $id)
            ->where('pacar_id', $pacar->id)
            ->first();
        
        if ($deleteComment) {
            $deleteComment->delete(); 

            session()->flash('message', 'Komentar Berhasil Dihapus');
        } else {
            session()->flash('message', 'Komentar Tidak Ditemukan');
        }
        
        $this->resetPage();
        
    }

    public function render()
    {
        $comments = Comment::with(['pacar', 'user'])
            ->where('pacar_id', Auth::user()->pacar->id)
            ->when($this->searchComment, function($query) {
                $query->whereHas('user', function($q) {
                    $q->where('name', 'like', '%' . $this->searchComment . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.pacar.data-comment-page', ['comment' => $comments])
            ->layout('pacar.layouts.app');
    }
}
