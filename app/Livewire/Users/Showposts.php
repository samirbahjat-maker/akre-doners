<?php

namespace App\Livewire\Users;

use App\Models\Comment;
use Livewire\Component;
use App\Models\Posts;
use App\Models\Reaction;
use Illuminate\Support\Facades\Auth;

class Showposts extends Component
{
    public $posts;
    public $commentContent = '';
    public $editingCommentId;
    public $editingContent;
    public $activeCommentPostId = null;

    // Modal state
    public $modalPostId = null;
    public $modalCommentContent = '';

    public function openModal($postId)
    {
        $this->modalPostId = $postId;
        $this->modalCommentContent = '';
    }

    public function closeModal()
    {
        $this->modalPostId = null;
        $this->modalCommentContent = '';
    }

    public function react($postId, $type)
    {
        $reaction = Reaction::where('post_id', $postId)
            ->where('user_id', Auth::id())
            ->first();

        if ($reaction) {
            if ($reaction->type === $type) {
                $reaction->delete();
            } else {
                $reaction->update(['type' => $type]);
            }
        } else {
            Reaction::create([
                'post_id' => $postId,
                'user_id' => Auth::id(),
                'type'    => $type,
            ]);
        }
    }

    public function addComment($postId)
    {
        if (empty(trim($this->commentContent))) {
            $this->dispatch('alert', type: 'Error', title: __('word.oops'),
                text: __('word.comment_cannot_be_empty'), icon: 'error', postion: 'center', timer: 3000);
            return;
        }

        Comment::create([
            'post_id' => $postId,
            'user_id' => Auth::id(),
            'content' => $this->commentContent,
        ]);

        $isFirst = Comment::where('post_id', $postId)->count() === 1;
        if ($isFirst) $this->dispatch('firstComment');

        $this->reset('commentContent');
    }

   public function addModalComment($postId, $content)
{
    $content = trim($content);

    if (empty($content)) {
        $this->dispatch('alert', type: 'Error', title: __('word.oops'),
            text: __('word.comment_cannot_be_empty'), icon: 'error', postion: 'center', timer: 3000);
        return;
    }

    Comment::create([
        'post_id' => $postId,
        'user_id' => Auth::id(),
        'content' => $content,
    ]);

    $isFirst = Comment::where('post_id', $postId)->count() === 1;
    if ($isFirst) $this->dispatch('firstComment');

    // no need to reset $modalCommentContent since we're not using wire:model
    $this->posts = Posts::with(['admin', 'comments.user', 'reactions'])->latest()->get();
}
public function deleteComment($commentId)
{
    $comment = Comment::find($commentId);
    if (! $comment) return;

    if ($comment->user_id === Auth::id()) {
        $comment->delete();
    }

    // Always refresh regardless
    $this->posts = Posts::with(['admin', 'comments.user', 'reactions'])->latest()->get();
}
    public function editComment($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        if ($comment->user_id === Auth::id()) {
            $this->editingCommentId = $commentId;
            $this->editingContent   = $comment->content;
        }
    }

    public function updateComment()
    {
        if (empty(trim($this->editingContent))) {
            $this->dispatch('alert', type: 'Error', title: __('word.oops'),
                text: __('word.comment_cannot_be_empty'), icon: 'error', postion: 'center', timer: 3000);
            return;
        }

        $comment = Comment::findOrFail($this->editingCommentId);
        if ($comment->user_id === Auth::id()) {
            $comment->update(['content' => $this->editingContent]);
        }
        $this->reset(['editingCommentId', 'editingContent']);
    }

    

    public function toggleComment($postId)
    {
        $this->activeCommentPostId = $this->activeCommentPostId === $postId ? null : $postId;
    }

    public function render()
    {
        $this->posts = Posts::with(['admin', 'comments.user', 'reactions'])->latest()->get();
        return view('livewire.users.showposts');
    }
}