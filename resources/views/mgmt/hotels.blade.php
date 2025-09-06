@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('content')
    <div class="container-fluid px-5">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-0">Hotels</h4>
                    </div>
                    <div class="col-3">
                        <div class="text-center">
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Add"
                                href="javascript:void(0)"><i class="ti ti-plus"></i> Add New Hotel</a>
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
                    @if(auth()->user()->userType === 'superAdmin')
                        <div class="d-flex justify-content-end">
                            <form method="GET" action="{{ route('mgmt-hotels') }}">
                                <div class="input-group col-4">
                                    <select name="adminId" onchange="this.form.submit()" class="form-control">
                                        <option value="">-- All Admins --</option>
                                        @foreach($admins as $admin)
                                            <option value="{{ $admin->id }}" {{ request('adminId') == $admin->id ? 'selected' : '' }}>
                                                {{ $admin->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if(request('adminId'))
                                        <button type="button" id="clearBtn" class="btn btn-secondary">Clear</button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @endif

                    <table class="table align-middle text-nowrap mb-0 text-center">
                        <thead>
                            <tr>
                                <th scope="col">Sr.No</th>
                                <th scope="col" class="text-start">Hotel</th>
                                <th scope="col">Licence No</th>
                                <th scope="col">Username</th>
                                <th scope="col">Password</th>
                                <th scope="col">Added On</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if ($hotels->isNotEmpty())
                                @foreach ($hotels as $key => $data)
                                    <tr class="SizeRow">
                                        <td class="text-center">
                                            <h6 class="fw-semibold mb-0">
                                                {{ $key + 1 }}
                                            </h6>
                                        </td>
                                        <td class="text-start">
                                            <h6 class="fw-semibold mb-0">{{ $data->hotelName }}</h6>
                                            @if(auth()->user()->userType === 'superAdmin')
                                                <small>({{ $data->admin->name }})</small>
                                            @endif
                                        </td>
                                        <td>{{ $data->licenceNo }}</td>
                                        <td>{{ $data->scmUsername}}</td>
                                        <td>{{ $data->scmPassword}}</td>
                                        <td>{{ \Carbon\Carbon::parse($data->created_at)->format('d M Y')  }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <a class="fs-6 text-muted" href="javascript:void(0)" data-bs-toggle="dropdown"
                                                    aria-expanded="false" data-bs-placement="top" data-bs-title="Options">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item text-primary" data-bs-toggle="modal"
                                                            data-bs-target="#edit{{ $data->hotelId }}" href="javascript:void(0)">
                                                            <i class="ti ti-pencil"></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger sa-confirm"
                                                            data-id="{{ $data->hotelId }}" data-name="{{ $data->hotelName }}"><i
                                                                class="ti ti-trash"></i>
                                                            Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="edit{{ $data->hotelId }}" tabindex="-1" aria-labelledby="editUnitModalLabel"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editHotelModalLabel">Edit Hotel</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form method="post" action="{{ route('mgmt-hotel.update', $data->hotelId) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="row">
                                                        @if(auth()->user()->userType === 'superAdmin')
                                                            <div class="col-sm-12">
                                                                <label class="col-form-label">Admin</label>
                                                                <select name="adminId" class="form-control">
                                                                    <option value="">Select Admin</option>
                                                                    @foreach($admins as $admin)
                                                                        <option value="{{ $admin->id }}" {{ request('adminId') == $admin->id || old('adminId', $data->adminId == $admin->id) ? 'selected' : '' }}>
                                                                            {{ $admin->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            @else
                                                                <input type="hidden" name="adminId" value="{{ auth()->user()->id }}">
                                                            @endif
                                                        <div class="col-sm-12">
                                                            <div class="input-block mb-2">
                                                                <label class="col-form-label">Name</label>
                                                                <input class="form-control" type="text" name="hotelName"  placeholder="Enter Hotel Name"
                                                                  value="{{ old('hotelName', $data->hotelName) }}"  >
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="input-block mb-2">
                                                                <label class="col-form-label">Licence Type</label>
                                                                <select class="form-select" name="licenceType" id="edit_Licence_Type_{{ $data->hotelId }}">
                                                                    <option value="" disabled>Choose One</option>
                                                                    <option value="FL-II" {{ $data->licenceType == 'FL-II' ? 'selected' : '' }}>FL-II</option>
                                                                    <option value="FL-BR-II" {{ $data->licenceType == 'FL-BR-II' ? 'selected' : '' }}>FL-BR-II</option>
                                                                    <option value="FL-III" {{ $data->licenceType == 'FL-III' ? 'selected' : '' }}>FL-III</option>
                                                                    <option value="FL-IV" {{ $data->licenceType == 'FL-IV' ? 'selected' : '' }}>FL-IV</option>
                                                                    <option value="CL-III" {{ $data->licenceType == 'CL-III' ? 'selected' : '' }}>CL-III</option>
                                                                    <option value="FORM-E" {{ $data->licenceType == 'FORM-E' ? 'selected' : '' }}>FORM-E</option>
                                                                    <option value="E-II" {{ $data->licenceType == 'E-II' ? 'selected' : '' }}>E-II</option>
                                                                    <option value="CLBR-II" {{ $data->licenceType == 'CLBR-II' ? 'selected' : '' }}>CLBR-II</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-6">
                                                            <div class="input-block mb-2">
                                                                <label class="col-form-label">Licence No</label>
                                                                <input class="form-control" type="text" name="licenceNo" placeholder="Enter Hotel Licence No"
                                                                    value="{{  $data->licenceNumberOnly }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12" id="edit_Country_Licence_No_{{ $data->hotelId }}" style="display:none">
                                                            <div class="input-block mb-2">
                                                                <label class="col-form-label">Country Licence No</label>
                                                                <input class="form-control" type="text" name="countryLicenceNo" placeholder="Enter Country Licence No" value="{{ old('countryLicenceNo', $data->countryLicenceNo) }}" >
                                                            </div>
                                                        </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="input-block mb-2">
                                                                <label class="col-form-label">Address</label>
                                                                <input class="form-control" type="text" name="address"  placeholder="Enter Hotel Address"  value="{{ old('address', $data->address) }}" >
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="input-block md-2">
                                                                <label class="col-form-label">SCM User Name</label>
                                                                <input class="form-control" type="text" name="scmUsername" placeholder="SCM Username"
                                                                     value="{{ old('scmUsername', $data->scmUsername) }}" >
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 mb-2">
                                                            <div class="input-block md-2">
                                                                <label class="col-form-label">SCM Password</label>
                                                                <input class="form-control" type="text" name="scmPassword"  placeholder="SCM Password"
                                                                     value="{{ old('scmPassword', $data->scmPassword) }}" >
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Update Hotel</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7"> No Data Found !</td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-body-secondary pb-0">
                    {{ $hotels->links() }}
                </div>
            </div>

            <!-- Add Hotel Modal -->
            <div class="modal fade" id="Add" tabindex="-1" aria-labelledby="addHotelModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addHotelModalLabel">Add New Hotel</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" id="HotelForm">
                            <div class="modal-body">
                                <div class="row">
                                    @if(auth()->user()->userType === 'superAdmin')
                                        <div class="col-sm-12">
                                            <label class="col-form-label">Admin</label>
                                            <select name="adminId"class="form-control">
                                                <option value="">Select Admin</option>
                                                @foreach($admins as $admin)
                                                    <option value="{{ $admin->id }}" {{ request('adminId') == $admin->id ? 'selected' : '' }}>
                                                        {{ $admin->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @else
                                        <input type="hidden" name="adminId" value="{{ auth()->user()->id }}">
                                    @endif
                                    <div class="col-sm-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Name</label>
                                            <input class="form-control" type="text" name="hotelName" id="Hotel_Name"
                                                placeholder="Enter Hotel Name" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Licence No</label>
                                            <select class="form-select" name="licenceType" id="add_Licence_Type" required>
                                                <option value="" selected disabled>Chooes One</option>
                                                <option value="FL-II">FL-II</option>
                                                <option value="FL-BR-II">FL-BR-II</option>
                                                <option value="FL-III">FL-III</option>
                                                <option value="FL-IV">FL-IV</option>
                                                <option value="CL-III">CL-III</option>
                                                <option value="FORM-E">FORM-E</option>
                                                <option value="E-II">E-II</option>
                                                <option value="CLBR-II">CLBR-II</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Licence No</label>
                                            <input class="form-control" type="text" name="licenceNo" id="Licence_No"
                                                placeholder="Enter Hotel Licence No" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-12" id="add_Country_Licence_No" style="display:none">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Country Licence No</label>
                                            <input class="form-control" type="text" name="countryLicenceNo"
                                                placeholder="Enter Country Licence No">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="input-block mb-2">
                                        <label class="col-form-label">Address</label>
                                        <input class="form-control" type="text" name="address" id="Address"
                                            placeholder="Enter Hotel Address" required>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="input-block md-2">
                                        <label class="col-form-label">SCM User Name</label>
                                        <input class="form-control" type="text" name="scmUsername" id="SCM_Username"
                                            placeholder="SCM Username" required>
                                    </div>
                                </div>
                                <div class="col-sm-12 mb-2">
                                    <div class="input-block md-2">
                                        <label class="col-form-label">SCM Password</label>
                                        <input class="form-control" type="text" name="scmPassword" id="SCM_Password"
                                            placeholder="SCM Password" required>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Hotel</button>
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
        $(document).ready(function () {
            $(document).on('click', '#clearBtn', function () {
                let url = new URL(window.location.href);
                url.searchParams.delete('adminId');
                window.location.href = url.toString();
            });
            $('#add_Licence_Type').on('change', function () {
                if ($(this).val() === "FL-II") {
                    $('#add_Country_Licence_No').show();
                } else {
                    $('#add_Country_Licence_No').hide();
                }
            });

            $('[id^="edit_Licence_Type_"]').each(function () {
                const hotelId = this.id.split('_').pop();
                const $countryDiv = $(`#edit_Country_Licence_No_${hotelId}`);

                if ($countryDiv.length) {
                    $(this).on('change', function () {
                        if ($(this).val() === "FL-II") {
                            $countryDiv.show();
                        } else {
                            $countryDiv.hide();
                        }
                    });

                    if ($(this).val() === "FL-II") {
                        $countryDiv.show();
                    }
                }
            });

            $('#term').on('keyup', function () {
                const term = $(this).val().trim().toLowerCase();

                $('#dataTable > tbody > tr').each(function () {
                    const name = $(this).find('td').eq(1).text().toLowerCase();
                    $(this).toggle(name.includes(term));
                });
            });

            $('#HotelForm').submit(function (event) {
                event.preventDefault();
                var form = this;
                var formData = new FormData(form);
                $.ajax({
                    url: "{{ route('mgmt-hotel.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function (response) {
                        console.log(response);

                        if (response["success"] == true) {
                            Swal.fire("Success!", response['message'], "success").then(() => {
                                $(form).closest('.modal').modal('hide');
                                location.reload();
                            });
                        } else {
                            $('#HotelForm .form-control').removeClass('is-invalid');
                            $('#HotelForm .invalid-feedback').remove();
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

            $(document).on("click", ".sa-confirm", function () {
                const Id = $(this).data("id");
                const Name = $(this).data("name");
                Swal.fire({
                    title: "Are you sure?",
                    text: `You want to delete '${Name}' Hotel!`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('mgmt-hotel.delete') }}",
                            type: "POST",
                            dataType: "json",
                            data: {
                                id: Id,
                            },
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire("Deleted!", response.message, "success").then(() => {
                                        $(`.sa-confirm[data-id='${Id}']`).closest(
                                            ".SizeRow").remove();
                                        setTimeout(function () {
                                            location.reload();
                                        }, 1000);
                                    });
                                } else {
                                    Swal.fire("Error!", "Something went wrong. Please try again.",
                                        "error");
                                }
                            },
                            error: function (xhr, status, error) {
                                Swal.fire("Error!", "Something went wrong. Please try again.",
                                    "error");
                                console.error("AJAX Error:", error);
                            },
                        });
                    }
                });
            });
        });
    </script>
@endsection