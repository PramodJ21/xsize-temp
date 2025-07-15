@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('content')
    <div class="container-fluid px-5">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-0">Admins</h4>
                    </div>
                    <div class="col-3">
                        <div class="text-center">
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Add"
                                href="javascript:void(0)"><i class="ti ti-plus"></i> Add New Admin</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                <strong>{{ session('error') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <div class="product-list">
            <div class="card">
                <div class="card-body p-3">
                    <table class="table align-middle text-nowrap mb-0 text-center">
                        <thead>
                            <tr>
                                <th scope="col">Sr.No</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Project Name</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($admins->isNotEmpty())
                                @foreach ($admins as $key => $add)
                                    <tr class="userRow">
                                        <td class="text-center">
                                            <h6 class="fw-semibold mb-0">
                                                {{ ($admins->currentPage() - 1) * $admins->perPage() + $key + 1 }}
                                            </h6>
                                        </td>
                                        <td class="text-center">
                                            <h6 class="fw-semibold mb-0">{{ $add->name }}</h6>
                                        </td>
                                        <td class="text-center">
                                            <p class="mb-0 fw-normal">{{ $add->email }}</p>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <span
                                                    class="badge bg-{{ $add->status == 1 ? 'success' : 'danger' }} rounded-3 fw-semibold">{{ $add->status == 1 ? 'Active' : 'Block' }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <a class="fs-6 text-muted" href="javascript:void(0)" data-bs-toggle="dropdown"
                                                    aria-expanded="false" data-bs-placement="top" data-bs-title="Options">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item text-primary" data-bs-toggle="modal"
                                                            data-bs-target="#edit{{ $add->addId }}" href="javascript:void(0)">
                                                            <i class="ti ti-pencil"></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger sa-confirm" data-id="{{ $add->addId }}"
                                                            data-name="{{ $add->addName }}"><i class="ti ti-trash"></i> Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="edit{{ $add->addId }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">New Category</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form method="post" enctype="multipart/form-data" action="">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="name" class="form-label">Name</label>
                                                            <input type="text" name="name" value="{{ old('name', $add->catName) }}"
                                                                class="form-control @error('name') is-invalid @enderror">
                                                            @error('name')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                            <input type="hidden" name="id" value="{{ $add->catId }}">
                                                        </div>


                                                        <div class="mb-3">
                                                            <label for="image" class="form-label">Image</label>
                                                            <input hidden type="text" name="image" id="image-{{ $add->catId }}"
                                                                value="{{ old('image', $add->catImg) }}"
                                                                class="form-control @error('image') is-invalid @enderror">
                                                            @error('image')
                                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                            @enderror

                                                            <div class="dropzone dz-clickable mb-2 flex-wrap"
                                                                id="dropzone-{{ $add->catId }}" data-cat-id="{{ $add->catId }}">
                                                                <div class="dz-default dz-message">
                                                                    <button class="dz-button" type="button">Drop files here or click
                                                                        to
                                                                        upload</button>
                                                                </div>
                                                            </div>
                                                            @if (!empty($add->catImg))
                                                                <img src="{{ asset('uploads/categories/' . $add->catImg) }}"
                                                                    alt="Category Image" class="rounded-circle" width="50" height="50"
                                                                    style="object-fit: cover;">
                                                            @else
                                                                <span class="text-muted">No Image</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">No</button>
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5"> No Data Found !</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-body-secondary pb-0">
                    {{ $admins->links() }}
                </div>
            </div>


            <div class="modal fade" id="Add" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">New Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" enctype="multipart/form-data" id="categoryForm" name="categoryForm">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        aria-describedby="emailHelp">
                                    <p></p>
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <input hidden type="text" name="image" class="form-control" id="image">
                                    <div class="dropzone dz-clickable mb-2 flex-wrap" id="myDropzone">
                                        <div class="dz-default dz-message"><button class="dz-button" type="button">Drop
                                                files
                                                here or click to
                                                upload</button></div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customJs')
    <script>
        $(document).on("click", ".sa-confirm", function () {
            const Id = $(this).data("id");
            const Name = $(this).data("name");
            Swal.fire({
                title: "Are you sure?",
                text: `You want to delete '${Name}' Category!`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "pro",
                        type: "POST",
                        dataType: "json",
                        data: {
                            id: Id,
                        },
                        success: function (response) {
                            if (response.status) {
                                Swal.fire("Deleted!", response.message, "success").then(() => {
                                    $(`.sa-confirm[data-id='${Id}']`).closest(".userRow").remove();
                                    setTimeout(function () {
                                        location.reload();
                                    }, 1000);
                                });
                            } else {
                                Swal.fire("Error!", "Something went wrong. Please try again.", "error");
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.fire("Error!", "Something went wrong. Please try again.", "error");
                            console.error("AJAX Error:", error);
                        },
                    });
                }
            });
        });


        $('#categoryForm').submit(function (event) {
            event.preventDefault();
            var form = this;
            var formData = new FormData(form);
            $.ajax({
                url: "",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (response) {
                    if (response["status"] == true) {
                        Swal.fire("Success!", response['message'], "success").then(() => {
                            $(form).closest('.modal').modal('hide');
                            location.reload();
                        });
                    } else {
                        $('#categoryForm .form-control').removeClass('is-invalid');
                        $('#categoryForm .invalid-feedback').remove();
                        if (response.errors) {
                            $.each(response.errors, function (field, messages) {
                                const input = $(`[name="${field}"]`);
                                input.addClass('is-invalid');
                                input.siblings('p').remove();
                                input.after(`<p class="invalid-feedback">${messages[0]}</p>`);
                            });
                        }
                    }
                },
                error: function (jqXHR, exception) {
                    console.log('something went wrong.');
                    Swal.fire("Error!", "AJAX request failed. Please try again.", "error");
                }
            });
        });


    </script>
@endsection