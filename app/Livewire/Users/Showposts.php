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

   
    public $commentContent;

    public function react($postId, $type)
    {
        $reaction = Reaction::where('post_id', $postId)
            ->where('user_id', Auth::id())
            ->first();

        if ($reaction) {
            // If the same reaction is clicked again, remove it
            if ($reaction->type === $type) {
                $reaction->delete();
            } else {
                // Otherwise update to the new type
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

    public $editingCommentId;
    public $editingContent;

    public function addComment($postId)
    {

        // Prevent empty or whitespace-only comments
        if (empty(trim($this->commentContent))) {
            $this->dispatch(
                'alert',
                type: 'Error',
                title: 'Oops!',
                text: 'Comment cannot be empty.',
                icon: 'error',
                postion: 'center',
                timer: 3000
            );
            return;
        }

        Comment::create([
            'post_id' => $postId,
            'user_id' => Auth::id(),
            'content' => $this->commentContent,
        ]);
        $isFirst = \App\Models\Comment::where('post_id', $postId)->count() === 1;

        if ($isFirst) {
            $this->dispatch('firstComment');
        }
        $this->reset('commentContent');
        $this->toggleComment($postId);
    }

    public function updateComment()
    {
        if (empty(trim($this->editingContent))) {
            $this->dispatch(
                'alert',
                type: 'Error',
                title: 'Oops!',
                text: 'Comment cannot be empty.',
                icon: 'error',
                postion: 'center',
                timer: 3000
            );
            return;
        }

        $comment = Comment::findOrFail($this->editingCommentId);

        if ($comment->user_id === Auth::id()) {
            $comment->update(['content' => $this->editingContent]);
        }

        $this->reset(['editingCommentId', 'editingContent']);
    }

    public function editComment($commentId)
    {
        $comment = Comment::findOrFail($commentId);

        if ($comment->user_id === Auth::id()) {
            $this->editingCommentId = $commentId;
            $this->editingContent = $comment->content;
        }
    }

    public $activeCommentPostId = null;

    public function toggleComment($postId)
    {
        // If the same post is clicked again, close it
        if ($this->activeCommentPostId === $postId) {
            $this->activeCommentPostId = null;
        } else {
            $this->activeCommentPostId = $postId;
        }
    }


    public function deleteComment($commentId)
    {
        $comment = Comment::findOrFail($commentId);

        if ($comment->user_id === Auth::id()) {
            $comment->delete();
        }
    }

    public function render()
    {
        $this->posts = Posts::with(['admin', 'comments.user', 'reactions'])->latest()->get();
        return view('livewire.users.showposts');
    }
}
