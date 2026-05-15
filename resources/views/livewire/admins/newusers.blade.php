<div>
  
        <!-- USERS LIST -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">@lang('word.latest_members')</h3>
                <div class="card-tools">
                    <span class="badge text-bg-danger"> {{ $count_new_user }} @lang('word.new_members') </span>
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                    </button>
                    
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
                <div class="row text-center m-1">
                    <div class="row text-center m-1">
                        @foreach ($users as $user)
                            @php
                                $userimage = $user->img_path ? 'storage/' . $user->img_path : 'cars/default.jpg';
                            @endphp
                            <div class="col-3 p-2">
                                <img class="user-image rounded-circle shadow" src="{{ asset($userimage) }}"
                                    alt="User Image" style="height: 6rem; width: 6rem;" />
                                <a href="#" class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                                    data-bs-toggle="modal" data-bs-target="#userModal{{ $user->id }}" data-name="{{ $user->name }}"
                                    data-phone="{{ $user->phone_num }}" data-blood="{{ $user->blood_type }}"
                                    data-image="{{ asset($userimage) }}"
                                    data-created="{{ Carbon\Carbon::parse($user->created_at)->diffForHumans() }}">
                                    {{ $user->name }}
                                </a>
                                <div class="fs-8">{{ Carbon\Carbon::parse($user->created_at)->diffForHumans() }}</div>
                            </div>
                        @endforeach
                    </div>

                </div>
                <!-- /.users-list -->
            </div>
            <!-- /.card-body -->
            <div class="card-footer text-center">
                <a href="javascript:"
                    class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
                    @lang('word.all_users')</a>
            </div>
            <!-- /.card-footer -->
        </div>
        <!-- /.card -->
   
    <!-- User Info Modal -->
    @foreach ($users as $user)

    <div class="modal fade" id="userModal{{ $user->id }}" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">@lang('word.all_users')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                     @if ($user->img_path)
                                                    <img src="{{ asset($userimage) }}"
                                                        class="img-fluid rounded-circle m-2 shadow"
                                                        style="width:100px; height:100px; object-fit:cover;">
                                                @else
                                                    <i class="bi bi-person-circle" style="font-size:100px;"></i>
                                                @endif
                    <p><strong>@lang('word.name')</strong> <span id="modalUserName"></span></p>
                    <p><strong>@lang('word.phone'):</strong> <span id="modalUserPhone"></span></p>
                    <p><strong>@lang('word.blood_type'):</strong> <span id="modalUserBlood"></span></p>
                    <p><strong>@lang('word.joined'):</strong> <span id="modalUserCreated"></span></p>
                    
                
                </div>
                    <button class=" m-3 btn btn-primary" wire:click="active({{ $user->id }})">Active</button>

            </div>
        </div>
    </div>
    @endforeach
        
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var userModal = document.getElementById('userModal');
            userModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;

                // Extract info from data-* attributes
                var name = button.getAttribute('data-name');
                var phone = button.getAttribute('data-phone');
                var blood = button.getAttribute('data-blood');
                var image = button.getAttribute('data-image');
                var created = button.getAttribute('data-created');

                // Update modal content
                document.getElementById('modalUserName').textContent = name;
                document.getElementById('modalUserPhone').textContent = phone;
                document.getElementById('modalUserBlood').textContent = blood;
                document.getElementById('modalUserImage').src = image;
                document.getElementById('modalUserCreated').textContent = created;
            });
        });
    </script>

</div>
