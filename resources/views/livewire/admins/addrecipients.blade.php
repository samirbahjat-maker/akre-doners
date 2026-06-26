<div>
    <!-- Grid of @lang('word.blood_type') Cards -->
    <div class="container mt-4">
        <div class="row g-3">
            <!-- Example Card -->
            <div class="col-6 col-md-3">
                <div class="card text-center blood-card" data-bs-toggle="modal" data-bs-target="#bloodFormModal"
                    data-blood="O+">
                    <div class="card-body d-flex align-items-center justify-content-center" style="height:120px;">
                        <h3 class="card-title mb-0">O+</h3>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card text-center blood-card" data-bs-toggle="modal" data-bs-target="#bloodFormModal"
                    data-blood="A+">
                    <div class="card-body d-flex align-items-center justify-content-center" style="height:120px;">
                        <h3 class="card-title mb-0">A+</h3>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card text-center blood-card" data-bs-toggle="modal" data-bs-target="#bloodFormModal"
                    data-blood="B+">
                    <div class="card-body d-flex align-items-center justify-content-center" style="height:120px;">
                        <h3 class="card-title mb-0">B+</h3>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card text-center blood-card" data-bs-toggle="modal" data-bs-target="#bloodFormModal"
                    data-blood="AB+">
                    <div class="card-body d-flex align-items-center justify-content-center" style="height:120px;">
                        <h3 class="card-title mb-0">AB+</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center blood-card" data-bs-toggle="modal" data-bs-target="#bloodFormModal"
                    data-blood="O-">
                    <div class="card-body d-flex align-items-center justify-content-center" style="height:120px;">
                        <h3 class="card-title mb-0">O-</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center blood-card" data-bs-toggle="modal" data-bs-target="#bloodFormModal"
                    data-blood="A-">
                    <div class="card-body d-flex align-items-center justify-content-center" style="height:120px;">
                        <h3 class="card-title mb-0">A-</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center blood-card" data-bs-toggle="modal" data-bs-target="#bloodFormModal"
                    data-blood="B-">
                    <div class="card-body d-flex align-items-center justify-content-center" style="height:120px;">
                        <h3 class="card-title mb-0">B-</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card text-center blood-card" data-bs-toggle="modal" data-bs-target="#bloodFormModal"
                    data-blood="AB-">
                    <div class="card-body d-flex align-items-center justify-content-center" style="height:120px;">
                        <h3 class="card-title mb-0">AB-</h3>
                    </div>
                </div>
            </div>

            <!-- Add A-, B-, AB-, O- in same way -->
        </div>
    </div>

    <!-- Modal with Form -->
    <div class="modal fade" id="bloodFormModal" tabindex="-1" aria-labelledby="bloodFormModalLabel" aria-hidden="true"
        wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="bloodFormModalLabel">@lang('word.blood_type') @lang('word.form')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form wire:submit.prevent="addrecipient">
                        @csrf
                        <div class="mb-3">
                            <label for="bloodType" class="form-label">@lang('word.selected_blood_type')</label>
                            <input type="text" class="form-control" wire:model="blood_type" id="bloodType" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="FullName" class="form-label">@lang('word.name')</label>
                            <input type="text" class="form-control" wire:model="name" id="FullName"
                                aria-describedby="nameHelp" />
                            <div id="namwHelp" class="form-text">
                                @lang('word.name_instruction')
                            </div>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="FullName" class="form-label">@lang('word.hospital')</label>
                            <select class="form-select" wire:model="hospital" name="" id="FullName">
                                    <option value="">@lang('word.choose_hospital')</option>

                                @foreach ($hospitals as $hp)
                                    <option value="{{ $hp->id }}"> @lang('word.'.$hp->name) </option>
                                @endforeach
                                
                            </select>
                          
                        </div>
                        <div class="mb-3">
                            <label for="FullName" class="form-label">@lang('word.requst_type')</label>
                            <select class="form-select" wire:model="r_type" name="" id="FullName">
                                    <option value="">@lang('word.choose') </option>

                                @foreach ($r_types as $rt)
                                    <option value="{{ $rt }}"> @lang('word.'.$rt) </option>
                                @endforeach
                                
                            </select>
                          
                        </div>
                        <div class="form-group col-md-2 mb-3">
                            <label for="qty">@lang('word.qty')</label>
                            <input type="number" class="form-control" wire:model="qty" id="qty"
                                min="0.00" >
                        </div>
                        <div class="mb-3">
                            <label class="form-label">@lang('word.status')</label>

                            <select class="form-select" wire:model="status" name="">
                                <option value="" selected>@lang('word.choose') @lang('word.status')</option>
                                @foreach ($statusarr as $statu)
                                    <option value="{{ $statu }}"> @lang('word.'.$statu) </option>
                                @endforeach

                            </select>
                            @error('status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group col-md-12 mb-3">
                            <label for="notes">@lang('word.notes')</label>
                            <textarea id="notes" class="form-control" wire:model="notes"></textarea>
                        </div>
                        <div class="mb-3 form-check">

                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                <span wire:loading.remove>@lang('word.add')</span>
                                <span wire:loading>
                                    <span class="spinner-border spinner-border-sm me-2"></span> @lang('word.adding') ...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>





    <!-- Script to pass blood type into modal -->
    <script>
        var bloodFormModal = document.getElementById('bloodFormModal');
        bloodFormModal.addEventListener('show.bs.modal', function(event) {
            var trigger = event.relatedTarget;
            var bloodType = trigger.getAttribute('data-blood');
            var input = bloodFormModal.querySelector('#bloodType');
            input.value = bloodType;
            input.dispatchEvent(new Event('input')); // sync with Livewire
        });
    </script>

    <!-- Optional CSS to make cards look square and clickable -->
    <style>
        .blood-card {
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .blood-card:hover {

            border-color: linear-gradient(to right, #00eeff, #9333ea) 1;
            transform: scale(1.05);
            box-shadow: 0 0 10px rgb(0, 255, 242), 0 0 20px rgb(89, 4, 168);
            /* blue + purple glow */
        }
    </style>


</div>
