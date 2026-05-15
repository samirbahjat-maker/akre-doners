<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg border-0 rounded-4">
    <div class="card-body p-5">

        <!-- Profile Image (centered) -->
        <div class="d-flex justify-content-center mb-4">
            <div class="position-relative">
                <img src="{{ asset($admin->img_path ? 'storage/' . $admin->img_path : 'cars/default.jpg') }}"
                     class="rounded-circle border border-3 border-primary shadow-lg"
                     style="height: 8rem; width: 8rem;" alt="Admin Image">
                <button class="btn btn-sm btn-outline-primary position-absolute bottom-0 end-0"
                        data-bs-toggle="modal" data-bs-target="#editImage">
                    <i class="bi bi-camera"></i>
                </button>
            </div>
        </div>

        <!-- Texts (aligned to start/left) -->
        <div class="text-start">
            <!-- Name -->
            <h4 class="fw-bold mb-1">
                {{ $admin->name }}
                <button class="btn btn-sm btn-outline-secondary ms-2" data-bs-toggle="modal"
                        data-bs-target="#editName">
                    <i class="bi bi-pencil"></i>
                </button>
            </h4>

            <!-- Role -->
            <p class="text-muted mb-2">
                @lang('word.'.$admin->role)
                <button class="btn btn-sm btn-outline-secondary ms-2" data-bs-toggle="modal"
                        data-bs-target="#editRole">
                    <i class="bi bi-pencil"></i>
                </button>
            </p>

            <!-- Email -->
            <p class="mb-1">
                <i class="bi bi-envelope me-2"></i>{{ $admin->email }}
                <button class="btn btn-sm btn-outline-secondary ms-2" data-bs-toggle="modal"
                        data-bs-target="#editEmail">
                    <i class="bi bi-pencil"></i>
                </button>
            </p>

            <!-- Phone -->
            <p>
                <i class="bi bi-telephone me-2"></i>{{ $admin->phone_num }}
                <button class="btn btn-sm btn-outline-secondary ms-2" data-bs-toggle="modal"
                        data-bs-target="#editPhone">
                    <i class="bi bi-pencil"></i>
                </button>
            </p>
        </div>

        <!-- Password + Delete -->
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#changePassword">
                <i class="bi bi-key me-1"></i> @lang('word.change_password')
            </button>
            <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccount">
                <i class="bi bi-trash me-1"></i> @lang('word.delete_account')
            </button>
        </div>
    </div>
</div>





                    <!-- Individual Modals -->

                    <!-- Edit Image -->
                    <div class="modal fade" id="editImage" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow">
                                <div class="modal-header">
                                    <h5 class="modal-title">@lang('word.change_profile_image')</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form wire:submit.prevent="changeImages">
                                    <div class="modal-body">
                                        <input type="file" wire:model="image" class="form-control" accept="image/*">

                                        @if ($this->image)
                                            <img src="{{ $this->image->temporaryUrl() }}" class="img-thumbnail mt-2"
                                                width="100">
                                        @endif

                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
                                        <button type="submit" class="btn btn-primary">
                                            <span wire:loading wire:target="changeImage"
                                                class="spinner-border spinner-border-sm me-2"></span>
                                            @lang('word.upload')
                                        </button>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Name -->
                    <div class="modal fade" id="editName" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow">
                                <div class="modal-header">
                                    <h5 class="modal-title">@lang('word.edit_name')</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form wire:submit.prevent="updateName">
                                    <div class="modal-body">
                                        <input type="text" class="form-control" wire:model="editname">
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
                                        <button type="submit" class="btn btn-primary">
                                            <span wire:loading wire:target="updateName"
                                                class="spinner-border spinner-border-sm me-2"></span>
                                            @lang('word.save')
                                        </button>

                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Email -->
                    <div class="modal fade" id="editEmail" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow">
                                <div class="modal-header">
                                    <h5 class="modal-title">@lang('word.edit_email')</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form wire:submit.prevent="updateEmail">
                                    <div class="modal-body">
                                        <input type="email" class="form-control" wire:model="editemail">
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
                                        <button class="btn btn-primary">@lang('word.save')</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Phone -->
                    <div class="modal fade" id="editPhone" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow">
                                <div class="modal-header">
                                    <h5 class="modal-title">@lang('word.edit_phone')</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form wire:submit.prevent="updatePhone">
                                    <div class="modal-body">
                                        <input type="tel" class="form-control" wire:model="editphone">
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
                                        <button class="btn btn-primary">@lang('word.save')</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Role -->
                    <div class="modal fade" id="editRole" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow">
                                <div class="modal-header">
                                    <h5 class="modal-title">@lang('word.edit_role')</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form wire:submit.prevent="updateRole">
                                    <div class="modal-body">
                                        <select class="form-select" wire:model="edierole">
                                            <option value="Superadmin">@lang('word.superadmin') </option>
                                            <option value="hospital_admin">@lang('word.hospital_admin')</option>
                                            <option value="staff">@lang('word.staff')</option>
                                        </select>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
                                        <button class="btn btn-primary">@lang('word.save')</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Change Password Modal -->
                    <div class="modal fade" id="changePassword" tabindex="-1" wire:ignore.self aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow">
                                <div class="modal-header">
                                    <h5 class="modal-title">@lang('word.change_password')</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form wire:submit.prevent="editPassword">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">@lang('word.current_password')</label>
                                            <input type="password" class="form-control" wire:model="currentPassword">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">@lang('word.new_password')</label>
                                            <input type="password" class="form-control" wire:model="newPassword">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">@lang('word.confirm_new_password')</label>
                                            <input type="password" class="form-control"
                                                wire:model="newPassword_confirmation">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
                                        <button class="btn btn-warning">@lang('word.update_password')</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Account Modal -->
                    <div class="modal fade" id="deleteAccount" tabindex="-1"  wire:ignore.self aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow border-danger">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">@lang('word.confirm_deletion')</h5>
                                    <button type="button" class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-danger">
                                    @lang('word.action_cannot_be_undone')
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
                                    <button wire:click="deleteAccount" class="btn btn-danger">@lang('word.yes_delete')</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                window.addEventListener('close-modal', event => {
                    const modalId = event.detail.id;
                    const modalEl = document.getElementById(modalId);
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        modal.hide();
                    }
                    // Remove backdrop/z-index issues
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('padding-right');
                });
            </script>


        </div>
