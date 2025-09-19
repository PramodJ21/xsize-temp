@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('content')
    <div class="container-fluid px-5">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-0">Liquor Mfg State
                        </h4>
                    </div>
                    <div class="col-3">
                        <div class="text-center">
                            @can(['edit state'])
                                <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Add"
                                    href="javascript:void(0)"><i class="ti ti-plus"></i> Add New Mfg State</a>
                            @endcan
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
                                <th scope="col">Mfg State</th>

                                @can(['edit state'])
                                    <th scope="col">Action</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="userRow">
                                <td class="text-center">
                                    <h6 class="fw-semibold mb-0">1</h6>
                                </td>
                                <td class="text-center">
                                    <h6 class="fw-semibold mb-0">abcd</h6>
                                </td>
                                @can(['edit state'])
                                    <td>
                                        <div class="dropdown">
                                            <a class="fs-6 text-muted" href="javascript:void(0)" data-bs-toggle="dropdown"
                                                aria-expanded="false" data-bs-placement="top" data-bs-title="Options">
                                                <i class="ti ti-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item text-primary" data-bs-toggle="modal"
                                                        data-bs-target="#edit" href="javascript:void(0)">
                                                        <i class="ti ti-pencil"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger sa-confirm" data-id="" data-name=""><i
                                                            class="ti ti-trash"></i> Delete</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                            <tr>
                                <td colspan="7"> No Data Found !</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-body-secondary">
                    <!-- Pagination or other footer content -->
                </div>
            </div>

            <!-- Add mfgState Modal -->
            <div class="modal fade" id="Add" tabindex="-1" aria-labelledby="addmfgStateModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addmfgStateModalLabel">Add New Mfg State</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" action="">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="mfgState_name" class="form-label">Mfg State</label>
                                    <input type="text" class="form-control" id="mfgState_name" name="mfgState_name"
                                        required>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Mfg State</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit mfgState Modal -->
            <div class="modal fade" id="edit" tabindex="-1" aria-labelledby="editmfgStateModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editmfgStateModalLabel">Edit Mfg State</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" action="">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <input type="hidden" name="mfgState_id" id="edit_mfgState_id" value="">
                                <div class="mb-3">
                                    <label for="edit_mfgState_name" class="form-label">Mfg State</label>
                                    <input type="text" class="form-control" id="edit_mfgState_name" name="mfgState_name"
                                        required>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update Mfg State</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection