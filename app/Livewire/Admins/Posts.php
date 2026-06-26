<?php

namespace App\Livewire\Admins;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Posts as Po;
use PhpParser\Node\Stmt\TryCatch;

class Posts extends Component
{
    use WithFileUploads;

    public $content;
    public $media;
    public $posts = [];

    public function mount()
    {
        $this->posts = Po::with('admin')->get();
    }
    protected $rules = [
        'content' => 'required|string|max:610',
        'media'   => 'nullable|mimes:jpg,jpeg,png,gif,mp4,mov,avi,wmv|max:10240',
    ];
    public function save()
    {
        try {
             $this->validate();

        $path = null;

        if ($this->media) {
            $ext = strtolower($this->media->getClientOriginalExtension());

            if (in_array($ext, ['mp4', 'mov', 'avi', 'wmv'])) {
                // Store original temporarily
                $tempPath  = $this->media->store('posts/temp', 'public');
                $fullPath  = storage_path('app/public/' . $tempPath);

                $filename         = pathinfo($tempPath, PATHINFO_FILENAME);
                $convertedRelative = 'posts/' . $filename . '.mp4';
                $convertedPath     = storage_path('app/public/' . $convertedRelative);

                $ffmpeg        = 'C:\\ffmpeg\\bin\\ffmpeg.exe';
                $escapedInput  = escapeshellarg($fullPath);
                $escapedOutput = escapeshellarg($convertedPath);

                exec(
                    "\"{$ffmpeg}\" -i {$escapedInput} " .
                        "-c:v libx264 -profile:v baseline -level 3.0 " .
                        "-pix_fmt yuv420p " .
                        "-c:a aac -b:a 128k " .
                        "-movflags +faststart " .
                        "-y {$escapedOutput} 2>&1",
                    $output,
                    $returnCode
                );

                // Delete the temp original
                \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);

                // ✅ Use the converted path
                $path = $returnCode === 0 ? $convertedRelative : $tempPath;
            } else {
                $path = $this->media->store('posts', 'public');
            }
        }

        Po::create([
            'admin_id' => Auth::guard('admin')->user()->id,
            'content'  => $this->content,
            'media'    => $path,
        ]);

        $this->reset(['content', 'media']);

        $this->dispatch(
            'alert',
            type: 'Success',
            title: __('word.success_3'),
            text: __('word.the_post_created_successfully'),
            icon: 'success',
            postion: 'center',
            timer: 3000
        );
           
        } catch (\Exception $ex) {
            $this->dispatch(
            'alert',
            type: 'Error',
            title: __('word.error_4'),
            text: $ex->getMessage(),
            icon: 'error',
            postion: 'center',
            timer: 3000
        );
        }
       
    }


    public function render()
    {
        return view('livewire.admins.posts');
    }
}
