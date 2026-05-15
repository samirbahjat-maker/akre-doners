<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            AI Chat
        </div>
        <div class="card-body">
            <textarea class="form-control mb-2" rows="3"
                      wire:model="userMessage"
                      placeholder="Ask about blood donation..."></textarea>
            <button class="btn btn-success" wire:click="sendMessage">Send</button>

            @if($aiResponse)
                <div class="alert alert-info mt-3">
                    {{ $aiResponse }}
                </div>
            @endif
        </div>
    </div>
</div>
