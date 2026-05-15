<?php

namespace App\Livewire\Admins;

use App\Models\Posts;
use Livewire\Component;
use Livewire\WithPagination;

class Allposts extends Component
{
    use WithPagination;

    public $search = '';
    public $previewPost = null;

    public function showPreview($postId)
    {
        $this->previewPost = Posts::with(['admin', 'comments.user', 'reactions'])->find($postId);
    }
    
    public function closePreview()
    {
        $this->previewPost = null;
    }

    public $confirmingDelete = false;

public function confirmDelete()
{
    $this->confirmingDelete = true;
}

public function deletePost($postId)
{
    $post = Posts::find($postId);
    if ($post) {
        if ($post->media) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($post->media);
        }
        $post->delete();
    }
    $this->confirmingDelete = false;
    $this->closePreview();
}

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $posts = Posts::with(['admin', 'comments', 'reactions'])
            ->when($this->search, fn($q) => $q->where('content', 'like', '%' . $this->search . '%'))
            ->latest()
            ->paginate(12);

        return view('livewire.admins.allposts', compact('posts'));
    }
}