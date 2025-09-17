@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('customCss')
    <link rel="stylesheet" href="{{ asset('assets/libs/Sale_files/jquery-ui.min.css')}} " />
    <style>
        .ui-datepicker .ui-state-highlight {
            border: 1px solid #5d87ff !important;
            background: #cce0ff !important;
            color: #000 !important;
            height: auto !important;
            margin-bottom: 0 !important;
            border-radius: 0% !important;
            box-shadow: none !important;
            animation: none !important;
        }

        div.ui-datepicker {
            z-index: 1200 !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-5 " style="max-width: -webkit-fill-available;">
        <div class="row">
            <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="col-3">
                            <h4 class="fw-semibold mb-0">Purchase</h4>
                        </div>
                        <div class=" d-flex justify-self-end justify-content-between">
                            <div> {{-- <span class="ms-3 fs-6"><a href="print_purchase_list.php"><i
                                            class="fa-solid fa-file-arrow-down text-dark"></i></a></span>--}}

                                <a href="javascript:void(0)" class="btn btn-info font-medium me-2" type="button"><i
                                        class="fa-solid fa-file-arrow-down  fs-6"></i></a>
                            </div>
                            <div class="text-end"><a type="button" class="btn btn-outline-primary"
                                    href="{{ route('purchase.create') }}"><i class="ti ti-plus"></i>Add Purchase</a></div>
                        </div>
                    </div>
                </div>
            </div>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                    <strong>{{ session('success') }}</strong><button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>@endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                    <strong>{{ session('error') }}</strong><button type="button" class="btn-close" data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>@endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>@endforeach
                    </ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="product-list">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-end mb-3">
                            <div class="col-4">
                                <form class="d-flex mb-3" role="search" method="GET" action="{{ route('purchase') }}">
                                    <div class="input-group">
                                        <select class="form-select mx-1 border-primary" id="field" name="field"
                                            onchange="focusFindStr()">
                                            <option value="pId">ID</option>
                                            <option value="tpdate">Date</option>
                                            <option value="supplier">Supplier</option>
                                            <option value="tpNo">TP No</option>
                                        </select>
                                        <input type="text" id="findstr" class="form-control border-primary"
                                            placeholder="Enter Name or Id" aria-label="Recipient's username"
                                            aria-describedby="basic-addon2" name="q" value="{{ request('q') }}"
                                            autocomplete="off">
                                        <button class=" btn btn-outline-primary text-primary font-medium"
                                            type="submit">Search</button>
                                        <a href="{{ route('purchase') }}"
                                            class="btn btn-outline-warning text-warning font-medium" type="button">Clear</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <table class="table align-middle text-nowrap mb-0 text-center">
                            <thead class="text-center">
                                <tr class="table-primary">
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">ID</th>
                                    <th scope="col">TP No</th>
                                    <th scope="col">TP Date</th>
                                    <th scope="col">Supplier</th>
                                    <th scope="col">Created At</th>
                                    <th scope="col">Modified</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($pur->isNotEmpty())
                                    @foreach ($pur as $key => $item)
                                        <tr class="userRow">
                                            <td class="text-center">
                                                <h6 class="fw-semibold mb-0">
                                                    {{ ($pur->currentPage() - 1) * $pur->perPage() + $key + 1 }}
                                                </h6>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('purchase.edit', $item->pId) }}">
                                                    <h6 class=" fw-semibold mb-0">#{{ $item->pId }} </h6>
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <h6 class="fw-semibold mb-0 ">{{ $item->tpNo }}</h6>
                                            </td>
                                            <td class="text-center">
                                                <h6 class="fw-semibold mb-0 ">
                                                    {{ \Carbon\Carbon::parse($item->tpDate)->format('d-M-Y') }}
                                                </h6>
                                            </td>
                                            <td class="text-center">
                                                <p class="mb-0 fw-normal">{{ $item->Supplier->name }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="mb-0 fw-normal">
                                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d-M-Y') }}
                                                </p>
                                            </td>
                                            <td class="text-center">
                                                <p class="mb-0 fw-normal">{{ $item->ModifyBy->name }}</p>
                                            </td>
                                            <td class="text-center">
                                                <a class="btn btn-primary btn-sm me-2"
                                                    href="{{ route('purchase.edit', $item->pId) }}"><i class="fa-solid fa-pen"></i>
                                                </a>
                                                <button class="btn btn-outline-danger btn-sm sa-confirm" data-id="{{ $item->pId }}"
                                                    data-name="{{ $item->tpNo }}"><i class="fa-solid fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8">No Data Found !</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-body-secondary pb-0">
                        {{ $pur->links() }}
                    </div>
                </div>
            </div>
        </div>
</div>@endsection

@section('customJs')
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script>function focusFindStr() {
            var ddvalue = document.getElementById('field').value;
            var findstr = document.getElementById('findstr');
            if (!findstr) return;

            if (ddvalue.toLowerCase() === 'tpdate') {
                $(findstr).val('');

                $(findstr).datepicker({
                    maxDate: new Date(),
                    dateFormat: "dd-M-yy",
                    language: "en",
                    autoClose: true,
                });
            }

            else {
                $(findstr).val('');

                if ($(findstr).data('datepicker')) {
                    $(findstr).datepicker('destroy');
                }
            }

            setTimeout(function () {
                findstr.focus();
                findstr.value = '';
            }

                , 10);
        }




        $(document).on("click", ".sa-confirm", function () {
            const Id = $(this).data("id");
            const Name = $(this).data("name");

            Swal.fire({

                title: "Are you sure?",
                text: `You want to delete '${Name}' Item !`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({

                        url: "{{ route('purchase.delete') }}",
                        type: "POST",
                        dataType: "json",
                        data: {
                            id: Id,
                        }

                        ,
                        success: function (response) {
                            if (response.success) {
                                Swal.fire("Deleted!", response.message, "success").then(() => {
                                    $(`.sa-confirm[data-id='${Id}']`).closest(".userRow").remove();

                                    setTimeout(function () {
                                        location.reload();
                                    }

                                        , 1000);
                                });
                            }

                            else {
                                Swal.fire("Error!", "Something went wrong. Please try again.", "error");
                            }
                        }

                        ,
                        error: function (xhr, status, error) {
                            Swal.fire("Error!", "Something went wrong. Please try again.", "error");
                            console.error("AJAX Error:", error);
                        }

                        ,
                    });
                }
            });
        });
    </script>
@endsection