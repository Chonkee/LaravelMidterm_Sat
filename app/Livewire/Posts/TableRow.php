<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class TableRow extends Component
{
    public Post $post;
    public function archive() {
        $this->post->update(['isArchived' => !$this->post->isArchived]);
    }

    public function delete() {
        $this->post->delete();
    }
    public function render()
    {
        return view('livewire.posts.table-row');
    }
}
