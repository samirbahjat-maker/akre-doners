<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class Chatbot extends Component
{
    public bool $isOpen = false;
    public array $messages = [];
    public string $input = '';
    public bool $isTyping = false;

    public function toggle(): void
    {
        $this->isOpen = !$this->isOpen;

        if ($this->isOpen && empty($this->messages)) {
            $this->messages[] = [
                'role'    => 'assistant',
                'content' => __('word.chatbot_greeting'),
                'time'    => now()->format('H:i'),
            ];
        }
    }

    public function send(): void
    {
        $input = trim($this->input);
        if (empty($input)) return;

        // Add user message
        $this->messages[] = [
            'role'    => 'user',
            'content' => $input,
            'time'    => now()->format('H:i'),
        ];

        $this->input     = '';
        $this->isTyping  = true;

        // Build conversation history for API
        $history = collect($this->messages)
            ->filter(fn($m) => in_array($m['role'], ['user', 'assistant']))
            ->map(fn($m) => ['role' => $m['role'], 'content' => $m['content']])
            ->values()
            ->toArray();

        try {
            $response = Http::withHeaders([
                'x-api-key'         => config('services.anthropic.key'),
                'anthropic-version' => '2023-06-01',
                'Content-Type'      => 'application/json',
            ])->post('https://api.anthropic.com/v1/messages', [
                'model'      => 'claude-haiku-4-5-20251001',
                'max_tokens' => 500,
                'system'     => $this->systemPrompt(),
                'messages'   => $history,
            ]);

            $reply = $response->json('content.0.text')
                ?? __('word.chatbot_error');
        } catch (\Exception $e) {
            $reply = __('word.chatbot_error');
        }

        $this->isTyping = false;

        $this->messages[] = [
            'role'    => 'assistant',
            'content' => $reply,
            'time'    => now()->format('H:i'),
        ];

        $this->dispatch('clear-input'); // must match exactly

    }

    public function clearChat(): void
    {
        $this->messages = [];
        $this->isOpen   = false;
    }
    public function quickSend(string $message): void
    {
        $this->input = $message;
        $this->send();
    }
    private function systemPrompt(): string
    {
        $userName = Auth::check() ? Auth::user()->name : 'Guest';
        $locale   = app()->getLocale();

        return "You are a helpful assistant for the  Blood Bank Management System in Akre, Kurdistan Region, Iraq.
The user's name is {$userName}. Respond in the same language they write in (Arabic, Kurdish, or English).
Current app locale: {$locale}.

You help users with:
- Blood donation eligibility and requirements
- How to register as a donor
- Understanding blood types and compatibility
- How to request blood for patients
- Hospital information
- Emergency blood requests
- Account and profile questions

Keep responses concise, warm, and helpful. If asked about medical advice beyond blood donation, advise them to consult a doctor.
Never share other users' personal data. You do not have access to the database.";
    }

    public function render()
    {
        return view('livewire.users.chatbot');
    }
}
