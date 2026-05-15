<div>
   <div class="mb-3">
                        <label for="searchInput" class="form-label">@lang('word.search')</label>
                        <input type="text" class="form-control" id="searchInput" placeholder="@lang('word.search_recipiners')"
                            wire:model.live="query">
                    </div>
    <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">@lang('word.name')</th>
      <th scope="col">@lang('word.date')</th>
      <th scope="col">@lang('word.hospital')</th>
      <th scope="col">@lang('word.blood_type')</th>
      <th scope="col">@lang('word.status')</th>
      <th scope="col">@lang('word.qty')</th>
      <th scope="col">@lang('word.action')</th>
      
    </tr>
  </thead>
  <tbody>
    @foreach ($allrecipients as $recipient)
         <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $recipient->name }}</td>
      <td>{{ \Carbon\Carbon::parse($recipient->request_date)->translatedFormat('M d, Y') }}</td>

      <td>{{ $recipient->hospital }}</td>
      <td>{{ $recipient->blood_type }}</td>
      <td>@lang('word.' . $recipient->status)</td>
      <td>{{ $recipient->qty_units_needed }}</td>
       <td>
  <!-- Update button triggers modal -->
  <button class="btn btn-sm btn-outline-warning" 
          wire:click="editRecipient({{ $recipient->id }})"
          data-bs-toggle="modal" 
          data-bs-target="#editDonationModal">
    <i class="bi bi-pencil-square"></i> @lang('word.update')
  </button>



 
    <!-- Delete button -->
   <!-- Delete button triggers modal -->
<button class="btn btn-sm btn-outline-danger" 
        data-bs-toggle="modal" 
        data-bs-target="#confirmDeleteModal{{ $recipient->id }}">
  <i class="bi bi-trash"></i> @lang('word.delete')
</button>

 <!-- Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal{{ $recipient->id }}" tabindex="-1" aria-labelledby="confirmDeleteLabel{{ $recipient->id }}" aria-hidden="true" wire:ignore.self>
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="confirmDeleteLabel{{ $recipient->id }}">@lang('word.confirm_delete')</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        @lang('word.confirm_delete_text')
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
        
        <!-- Call Livewire delete method -->
        <button type="button" class="btn btn-danger" 
                wire:click="deleterecipient({{ $recipient->id }})" 
                data-bs-dismiss="modal">
          @lang('word.yes_delete')
        </button>
      </div>
      
    </div>
  </div>
</div>

  </td>
      
    </tr>
    @endforeach
  
   
  </tbody>

</table>
<div class="modal fade" id="editDonationModal" tabindex="-1" aria-labelledby="editDonationLabel" aria-hidden="true" wire:ignore.self>
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      
      <div class="modal-header">
      
        <h5 class="modal-title" id="editDonationLabel">@lang('word.recipient_updated')</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        
        <form wire:submit.prevent="updateDonation">
          <div class="mb-3">
            <label for="donationDate" class="form-label">@lang('word.donation_date')</label>
            <input type="date" class="form-control" id="donationDate"  wire:model="updatedonation_date">
          </div>
          
          <div class="mb-3">
            <label for="bloodType" class="form-label">@lang('word.blood_type')</label>
          
           
            <select class="form-select" id="bloodType" wire:model="blood_type">
              <option value="A+">A+</option>
              <option value="A-">A-</option>
              <option value="B+">B+</option>
              <option value="B-">B-</option>
              <option value="AB+">AB+</option>
              <option value="AB-">AB-</option>
              <option value="O+">O+</option>
              <option value="O-">O-</option>
            </select>
          </div>
          
          <div class="mb-3">
            <label for="qty" class="form-label">@lang('word.qty')</label>
            <input type="number" class="form-control" id="qty" wire:model="qty_units_needed" step="0.25">
          </div>
          
          <div class="mb-3">
            <label for="status" class="form-label">@lang('word.status')</label>
            <select class="form-select" id="status" wire:model="status">
              <option value="requested">@lang('word.requested')</option>
              <option value="accepted">@lang('word.accepted')</option>
              <option value="fulfilled">@lang('word.fulfilled')</option>
              <option value="denied">@lang('word.denied')</option>
              <option value="cancelled">@lang('word.cancelled')</option>
              

            </select>
          </div>
          
          <div class="mb-3">
            <label for="notes" class="form-label">@lang('word.notes')</label>
            <textarea class="form-control" id="notes" wire:model="notes"></textarea>
          </div>
          @if (session('success'))
    <div class="alert alert-success alert-dismissible fade-message fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade-message fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

          <button type="submit" class="btn btn-primary">@lang('word.save_changes')</button>
        </form>
      </div>
      
    </div>
  </div>
</div>

</div>
