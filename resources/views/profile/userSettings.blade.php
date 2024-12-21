@extends('profile.partials.profile-header')

@section('profileContent')

    <!-- Settings Tab -->
    <div class="user-settings">
        <div class="mb-3 mt-3">
            <h6>Change Password</h6>
            <form method="post" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="mb-3 mt-4">
                    <label class="form-label" for="update_password_current_password">Current Password</label>
                    <input id="update_password_current_password" name="current_password" type="password"
                           class="form-control">
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2"/>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="update_password_password">New Password</label>
                    <input id="update_password_password" name="password" type="password" class="form-control">
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2"/>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="update_password_password_confirmation">Confirm New
                        Password</label>
                    <input id="update_password_password_confirmation" name="password_confirmation"
                           type="password" class="form-control">
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')"
                                   class="mt-2"/>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-primary">Change Password</button>
                </div>
            </form>
        </div>
        <hr>
        <div class="row">
            <div class="col-9">
                <h6 class="text-danger">Danger Zone</h6>
            </div>
            <div class=" col-3 mb-3 text-right">
                <button class="btn btn-outline-danger" data-bs-toggle="modal"
                        data-bs-target="#deleteAccountModal">
                    <i class="fas fa-trash"></i> Delete Account
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Account Modal -->
    <div class="modal fade" id="deleteAccountModal" tabindex="-1">
        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title text-danger">Delete Account</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete your account? This action cannot be undone.</p>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Confirm by typing DELETE</label>
                                <input type="text" class="form-control">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger">Delete Account</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Optional: Add custom JavaScript for additional interactivity
        document.addEventListener('DOMContentLoaded', function () {
            // Example: Validate delete account input
            const deleteAccountModal = document.getElementById('deleteAccountModal');
            const deleteConfirmInput = deleteAccountModal.querySelector('input');
            const deleteButton = deleteAccountModal.querySelector('.btn-danger');

            deleteConfirmInput.addEventListener('input', function () {
                deleteButton.disabled = this.value.toUpperCase() !== 'DELETE';
            });
        });
    </script>

@endsection
