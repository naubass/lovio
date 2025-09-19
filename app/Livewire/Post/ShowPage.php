<?php

namespace App\Livewire\Post;

use App\Models\Comment;
use App\Models\Pacar;
use App\Models\Profile;
use Livewire\Component;
use App\Services\PacarService;
use Illuminate\Support\Facades\Auth;

class ShowPage extends Component
{
    public $pacar;
    public $testimonials;
    public $hargaPerJam;
    public $bio;
    public $pacarId;

    public $newComment = '';
    public $replyInputs = [];
    public $editingCommentId = null;
    public $editingCommentText = '';

    public $activeReplyForm = null;
    public $activeRepliesShown = [];

    public $showReplyForm = [];
    public $showReplies = [];


    protected $rules = [
        'newComment' => 'required|string|min:2|max:1000',
    ];

    public function mount(Pacar $pacar, PacarService $pacarService)
    {
        $this->pacar = $pacar->load('categories');
        $this->pacar = $pacarService->getPacarWithTags($pacar->id);
        $this->testimonials = $pacarService->getTestimonials($pacar);
        $this->hargaPerJam = $pacar->harga_per_jam;
        $this->pacarId = $pacar->id;

        // ambil data bio di  profile
        $this->bio = Profile::where('user_id', $pacar->user_id)->value('bio') ?? 'Belum ada bio.';
    }

    public function postComment()
    {
        $this->validateOnly('newComment');

        Comment::create([
            'customer_id' => Auth::id(),
            'pacar_id' => $this->pacarId,
            'comment' => $this->newComment,
            'parent_id' => null,
        ]);

        $this->reset('newComment');
    }

    public function postReply($parentId)
    {
        $this->validate([
            "replyInputs.$parentId" => 'required|string|min:2|max:1000',
        ]);

        Comment::create([
            'customer_id' => Auth::id(),
            'pacar_id' => $this->pacarId,
            'comment' => $this->replyInputs[$parentId],
            'parent_id' => $parentId,
        ]);

        // ini untuk menampilkan balasan langsung setelah kirim
        $this->showReplies[$parentId] = true;

        unset($this->replyInputs[$parentId]);
    }

    public function editComment($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        if ($comment->customer_id !== Auth::id()) abort(403);

        $this->editingCommentId = $commentId;
        $this->editingCommentText = $comment->comment;
    }

    public function updateComment()
    {
        $this->validate([
            'editingCommentText' => 'required|string|min:2|max:1000',
        ]);

        $comment = Comment::findOrFail($this->editingCommentId);
        if ($comment->customer_id !== Auth::id()) abort(403);

        $comment->update([
            'comment' => $this->editingCommentText,
        ]);

        $this->reset(['editingCommentId', 'editingCommentText']);
    }

    public function deleteComment($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        if ($comment->customer_id !== Auth::id()) abort(403);

        $comment->delete();
    }

    public function render()
    {
        $comments = Comment::with('user')
            ->where('pacar_id', $this->pacarId)
            ->latest()
            ->orderBy('created_at', 'asc')
            ->get();

        return view('livewire.post.show-page', compact('comments'))
            ->layout('post.layouts.app');
    }
}
