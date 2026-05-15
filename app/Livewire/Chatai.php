<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Livewire\Component;

class Chatai extends Component
{
    public $userMessage;
    public $aiResponse;

    public function sendMessage()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('HUGGINGFACE_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api-inference.huggingface.co/models/google/flan-t5-small', [
            'inputs' => $this->userMessage,
        ]);

        if (!$response->successful()) {
            $this->aiResponse = "⚠️ HTTP Error: " . $response->status();
            return;
        }

        $json = $response->json();

        if (isset($json['error'])) {
            $this->aiResponse = "⚠️ API Error: " . $json['error'];
        } elseif (isset($json[0]['generated_text'])) {
            $this->aiResponse = $json[0]['generated_text'];
        } elseif (isset($json['generated_text'])) {
            $this->aiResponse = $json['generated_text'];
        } else {
            $this->aiResponse = json_encode($json);
        }
    }






    public function render()
    {
        return view('livewire.chatai');
    }
}
