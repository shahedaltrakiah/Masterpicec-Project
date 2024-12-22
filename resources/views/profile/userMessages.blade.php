@extends('profile.partials.profile-header')

@section('profileContent')
    <div class="user-messages py-2">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 " style="font-size: 25px;"> All Messages</h6>
                    </div>
                </div>
                <!-- Messages List -->
                <div class="message-list">
                    @if($sentMessages->isEmpty())
                        <div class="p-3 text-center text-muted">No messages found.</div>
                    @else
                        @foreach($sentMessages as $message)
                            <div class="message-item d-flex border-bottom p-3">
                                <div class="message-content flex-grow-1">
                                    <div class=" row ">
                                        <div class="col-11">
                                            <h6 class="mb-2" style="font-size: 22px;">Admin Team</h6>
                                            <div class="message-preview text-muted">
                                                {{ $message->content }}
                                            </div>
                                            @if($message->reply_content)
                                                <div class="reply-content mt-2 text-primary">
                                                    <strong>Reply:</strong> {{ $message->reply_content }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-1 text-right">
                                            <small class="text-muted">{{ \Illuminate\Support\Carbon::parse($message->created_at)->format('Y-m-d') }}</small>
                                            <div class="ms-3 mt-2">
                                                <button type="button" class="btn btn-sm btn-link text-danger delete-message-btn" data-id="{{ $message->id }}">
                                                    <i class="fas fa-trash-alt"></i> <!-- Trash icon -->
                                                </button>
                                                <form id="delete-form-{{ $message->id }}" action="{{ route('profile.userMessages.delete', $message->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-message-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const messageId = this.getAttribute('data-id');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById(`delete-form-${messageId}`).submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection
