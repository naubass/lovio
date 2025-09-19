<?php

namespace App\Livewire\Post;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Events\MessageSent;
use App\Models\ChatSession;
use Illuminate\Support\Facades\Auth;

class ChatPage extends Component
{
    use WithFileUploads;

    public $chatSession;
    public $messages;
    public $is_read;
    public $newMessage = '';
    public $photo; // Untuk upload gambar

    public $previewImageUrl = null;
    public $showImageModal = false;

    
    protected $listeners = [
        'uploadPhotoFromCamera' => 'handleCameraUpload',
    ];
    
    public function previewImage($url)
    {
        $this->previewImageUrl = $url;
        $this->showImageModal = true;
    }

    public function closeImageModal()
    {
        $this->showImageModal = false;
        $this->previewImageUrl = null;
    }

    public function mount(ChatSession $chatSession)
    {
        abort_unless(Auth::check(), 403);
        $this->chatSession = $chatSession;
        $this->messages = $chatSession->messages()->latest()->get()->reverse()->values()->all();

        $latestmessage = $this->chatSession->messages()->latest()->first();
        $this->is_read = $latestmessage->is_read ?? null;
    }

    public function sendMessage()
    {
        $this->validate([
            'photo' => 'nullable|image|mimes:jpeg,jpg,png,jpg,gif,svg|max:2048',
        ]);

        $senderId = Auth::id();
        $receiverId = null;

        $pacarId = $this->chatSession->pacar->id ?? null;

        if ($senderId == $this->chatSession->customer_id) {
            $receiverId = $pacarId;
        } elseif ($senderId == $pacarId) {
            $receiverId = $this->chatSession->customer_id;
        }

        if (!$receiverId) {
            session()->flash('error', 'Gagal mengirim pesan: data penerima tidak ditemukan.');
            return;
        }

        $messageText = $this->newMessage;

        if ($this->photo) {
            $path = $this->photo->store('chat_photos', 'public');
            $photoUrl = asset('storage/' . $path);
            $messageText .= "\n📷 Foto: {$photoUrl}";
        }

        $message = $this->chatSession->messages()->create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message' => $messageText,
            'is_read' => false, 
        ]);

        

        $this->messages[] = $message;

        $this->reset(['newMessage', 'photo']);

        $this->dispatch('message-sent');
    }

    public function refreshMessages()
    {
        if (!Auth::check()) {
        return redirect()->route('login'); // atau tampilkan notifikasi
    }

        $this->messages = $this->chatSession->messages()->latest()->get()->reverse()->values()->all();
    }

    public function deleteMessage($id)
    {
        $message = $this->chatSession->messages()->find($id);

        // Hanya pengirim yang bisa hapus
        if ($message && $message->sender_id === Auth::id()) {
            $message->delete();

            // Perbarui daftar pesan di tampilan
            $this->messages = $this->chatSession->messages()->latest()->get()->reverse();
        }
    }


    public function handleCameraUpload($base64Image)
    {
        // Kamu bisa konversi base64 ke file & simpan, namun butuh decoding manual.
        // Untuk sekarang biarkan kosong atau log dulu
        // Log::info("Foto dari kamera:", [$base64Image]);
    }


    public function render()
    {
        // $this->messages = $this->chatSession->messages()->latest()->get()->reverse();
        return view('livewire.post.chat-page')
            ->layout('post.layouts.chat');
    }
}
