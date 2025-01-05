@extends('profile.partials.profile-header')

@section('profileContent')

    <!-- My Recipes Tab -->
    <div class="user-recipes ">

        <!-- Create Tip Button -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <h6 class="font-weight-bold">My Kitchen Tips</h6>
            <!-- Button to trigger the modal -->
            <button type="button" class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#createTipModal">
                <img src="{{ URL::asset('images/add.png')}}" style="max-width: 18px; margin-right: 5px; margin-top: -5px">
                Create Tip
            </button>

            <!-- Create Tip Modal -->
            <div class="modal fade" id="createTipModal" tabindex="-1" aria-labelledby="createTipModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="createTipModalLabel">Create Kitchen Tip</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="createTipForm" action="{{ route('profile.createKitchenTip') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" id="title" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" name="image" id="image" class="form-control">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        <div class="row" id="recipes-container">
            @foreach(Auth::user()->KitchenTips as $kitchenTip)
                <div class="col-lg-3 col-md-4 col-4">
                    <figure class="my-3 my-md-4 tstbite-card rounded-6 overflow-hidden">

                        <!-- Icon Container -->
                        <div class="icon-container d-flex justify-content-between p-2">
                            <!-- Edit Icon -->
                            <button type="button" class="heart-icon" title="Edit Tip"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editTipModal"
                                    data-id="{{ $kitchenTip->id }}"
                                    data-title="{{ $kitchenTip->title }}"
                                    data-description="{{ $kitchenTip->description }}"
                                    data-image="{{ $kitchenTip->image }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="19.122"
                                     viewBox="0 0 20 19.122">
                                    <path
                                        d="M.212,18.735a.994.994,0,0,1-.181-.857l1-4a1,1,0,0,1,.264-.464l12.5-12.5A3.12,3.12,0,0,1,16.606.059l.2.047L17,.163a3.122,3.122,0,0,1,1.211,5.166l-12.5,12.5a1,1,0,0,1-.464.264l-4,1A1.006,1.006,0,0,1,1,19.122,1,1,0,0,1,.212,18.735Zm15-16.407L2.9,14.632l-.529,2.115,2.115-.529,12.3-12.3a1.121,1.121,0,0,0-.5-1.876A1.172,1.172,0,0,0,16,2,1.114,1.114,0,0,0,15.208,2.328ZM10,19.121a1,1,0,1,1,0-2h9a1,1,0,0,1,0,2Z"
                                        fill="#ffffff" transform="translate(0 0)"></path>
                                </svg>
                            </button>

                            <!-- Delete Icon -->
                            <form action="{{ route('userKitchenTip.destroy', $kitchenTip->id) }}" method="POST" class="mb-0" id="delete-form-{{ $kitchenTip->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="heart-iconn" title="Remove from Favorites" style="background-color: #ea2323;" onclick="confirmDelete({{ $kitchenTip->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13.333" height="14.666"
                                         viewBox="0 0 13.333 14.666">
                                        <path
                                            d="M3.333,14.666a2,2,0,0,1-2-1.882l0-.118V4H.667a.667.667,0,0,1,0-1.334H3.333V2A2,2,0,0,1,5.216,0l.118,0H8a2,2,0,0,1,2,1.882L10,2v.667h2.667a.667.667,0,0,1,0,1.334H12v8.666a2,2,0,0,1-1.883,2l-.118,0Zm-.667-2a.666.666,0,0,0,.589.662l.077,0H10a.666.666,0,0,0,.662-.589l0-.078V4h-8Zm6-10V2a.666.666,0,0,0-.589-.662L8,1.333H5.333a.667.667,0,0,0-.662.589l0,.077v.667Zm-1.333,8v-4a.667.667,0,0,1,1.333,0v4a.667.667,0,1,1-1.333,0Zm-2.666,0v-4A.667.667,0,1,1,6,6.667v4a.667.667,0,1,1-1.333,0Z"
                                            fill="#ffffff"/>
                                    </svg>
                                </button>
                            </form>

                            <script>
                                function confirmDelete(id) {
                                    Swal.fire({
                                        title: 'Are you sure?',
                                        text: "You won't be able to undo this!",
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonText: 'Yes, delete it!',
                                        confirmButtonColor:'red',
                                        cancelButtonText: 'No, cancel!',
                                        reverseButtons: true
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            // If confirmed, submit the form
                                            document.getElementById('delete-form-' + id).submit();
                                        }
                                    });
                                }
                            </script>

                        </div>

                        <a href="{{ route('user.kitchenTip', $kitchenTip->id) }}"
                           class="tstbite-animation stretched-link rounded-6">
                            <img src="{{ URL::asset('images/' . $kitchenTip->image) }}" class="w-100 recipe-img"
                                 alt="{{$kitchenTip->title}}">
                        </a>
                        <figcaption class="tstbite-delicious border-0">
                            <div class="text-black pt-3 mb-2">
                                <a href="{{ route('user.kitchenTip', $kitchenTip->id) }}"
                                   class="text-black d-block mt-1 font-weight-semibold big">
                                    {{$kitchenTip->title}}
                                </a>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>


{{--        <div class="text-center py-5">--}}
{{--            <button id="load-more"--}}
{{--                    class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">--}}
{{--                Load More--}}
{{--            </button>--}}
{{--        </div>--}}

        <!-- Edit Tip Modal -->
        <div class="modal fade" id="editTipModal" tabindex="-1" aria-labelledby="editTipModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="editTipForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title" id="editTipModalLabel">Edit Kitchen Tip</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" id="editTipTitle" name="title" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea id="editTipDescription" rows="5" name="description" class="form-control" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" id="editTipImage" name="image" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editTipModal = document.getElementById('editTipModal');
            const editTipForm = document.getElementById('editTipForm');

            editTipModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const title = button.getAttribute('data-title');
                const description = button.getAttribute('data-description');
                const image = button.getAttribute('data-image');

                editTipForm.action = `/editKitchenTip/${id}`;

                document.getElementById('editTipTitle').value = title;
                document.getElementById('editTipDescription').value = description;
            });
        });

    </script>

@endsection
