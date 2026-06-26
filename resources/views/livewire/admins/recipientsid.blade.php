
<div>
    <div class="card">
    <div class="card-header">
        <h3>@lang('word.recipient_details')</h3>
    </div>
    <div class="card-body">
        @if ($accepted==='accepted')
            the request are accepted
        @else

        <form wire:submit.prevent="update" >
            @csrf
           

            <div class="mb-3">
                <label class="form-label"><strong>Name:</strong></label>
                <input type="text" name="name" class="form-control" value="{{ $recipient->name }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>@lang('word.blood_type'):</strong></label>
                <input type="text" name="blood_type" class="form-control" value="{{ $recipient->blood_type }}"readonly>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>@lang('word.quantity_needed')</strong></label>
                <input type="number" name="qty_units_needed" class="form-control" value="{{ $recipient->qty_units_needed }}"readonly>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Hospital:</strong></label>
                <input type="text" name="hospital" class="form-control" value="{{ $recipient->hospital }}"readonly>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>@lang('word.status'):</strong></label>
                <select name="status" wire:model="status" class="form-select">
                    <option value="requested" {{ $recipient->status == 'requested' ? 'selected' : '' }}>Requested</option>
                    <option value="accepted" {{ $recipient->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="fulfilled" {{ $recipient->status == 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                    <option value="denied" {{ $recipient->status == 'denied' ? 'selected' : '' }}>Denied</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">@lang('word.update_recipient')</button>
        </form>
        @endif
    </div>
</div>


</div>
