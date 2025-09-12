@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('content')
    <div class="container-fluid px-5 " style="max-width: -webkit-fill-available;">
        <div class="row">
            <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-3">
                            <h4 class="fw-semibold mb-0">My Item List</h4>
                        </div>
                        <div class="col-3">
                            <div class="text-end">
                                <a class="btn btn-primary" href="{{ route('myItem.create') }}"><i class="ti ti-plus"></i>
                                    Add New Item</a>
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
                        <div class="d-flex justify-content-end mb-3">
                            <div class="col-3">
                                <form class="d-flex mb-3" role="search" method="GET" action="{{ route('myItem') }}">
                                    <div class="input-group">
                                        <input type="text" class="form-control border-primary"
                                            placeholder="Enter Name or Id" aria-label="Recipient's username"
                                            aria-describedby="basic-addon2" type="search" name="q"
                                            value="{{ request('q') }}">
                                        <button class=" btn btn-outline-primary text-primary font-medium"
                                            type="submit">Search</button>
                                        <a href="{{ route('myItem') }}"
                                            class="btn btn-outline-warning text-warning font-medium" type="button">Clear</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <table class="table align-middle text-nowrap mb-0 text-center">
                            <thead>
                                <tr class="table-primary">
                                    <th scope="col">ID</th>
                                    <th scope="col" class="text-start">Name</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Brand</th>
                                    <th scope="col">Quality</th>
                                    <th scope="col">Mfg. State</th>
                                    <th scope="col">Active</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($myItem->isNotEmpty())
                                    @foreach ($myItem as $key => $item)
                                        <tr class="userRow">
                                            <td class="text-center">
                                                <a href="{{ route('myItem.edit', $item->gItemId) }}">
                                                    <h6 class=" fw-semibold mb-0">
                                                        {{ $item->gItemId }}
                                                    </h6>
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <h6 class="fw-semibold mb-0 text-start">{{ $item->gItemName }}</h6>
                                            </td>
                                            <td class="text-center">
                                                <p class="mb-0 fw-normal">{{ $item->Type->typeName }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="mb-0 fw-normal">{{ $item->Brand->brandName }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="mb-0 fw-normal">{{ $item->Quality->qualityName }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="mb-0 fw-normal">-</p>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-success rounded-3 fw-semibold">Yes</span>
                                            </td>
                                            <td class="text-center">
                                                <a class="btn btn-primary btn-sm" href="{{ route('myItem.edit', $item->gItemId) }}">
                                                    <i class="fa-solid fa-pen"></i></a>
                                                <button class="btn btn-outline-danger btn-sm sa-confirm"
                                                    data-id="{{ $item->gItemId }}" data-name="{{ $item->gItemName }}"><i
                                                        class="fa-solid fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8"> No Data Found !</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-body-secondary pb-0">
                        {{ $myItem->links() }}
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
                text: `You want to delete '${Name}' Item!`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('myItem.delete') }}",
                        type: "POST",
                        dataType: "json",
                        data: {
                            id: Id,
                        },
                        success: function (response) {
                            if (response.success) {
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
    </script>
@endsection