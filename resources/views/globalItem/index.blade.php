@extends('layouts.app')
@section('content')
    <div class="container-fluid px-5 {{ Auth::guard('admin')->user()->userType == 'user' ? 'nosidebar' : '' }}"
        style="max-width: -webkit-fill-available;">
        <div class="row">
            <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-3">
                            <h4 class="fw-semibold mb-0">Global Item List</h4>
                        </div>

                        <div class="col-3">
                            <div class="text-end">
                                <a class="btn btn-primary" href="{{ route('globalItem.create') }}"><i
                                        class="ti ti-plus"></i> Add New Item</a>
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
                                <form class="d-flex" role="search">
                                    <input class="form-control me-2 border-dark" type="search"
                                        placeholder="Enter Name or Id" aria-label="Search" />
                                    <button class="btn btn-outline-success" type="submit">Search</button>
                                </form>
                            </div>
                        </div>
                        <table class="table align-middle text-nowrap mb-0 text-center">
                            <thead>
                                <tr class="table-primary">
                                    <th scope="col">ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Brand</th>
                                    <th scope="col">Quality</th>
                                    <th scope="col">Mfg. State</th>
                                    <th scope="col">Active</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="productRow">
                                    <td class="text-center">
                                        <h6 class="fw-semibold mb-0">1</h6>
                                    </td>
                                    <td class="text-center">
                                        <h6 class="fw-semibold mb-0">BUDWEISER MAGNUM UNIVERSAL KING OF BEERS .(CAN)</h6>
                                    </td>
                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">Fermented Liquors</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">Strong Beer</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">Indian</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">Local</p>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success rounded-3 fw-semibold">Yes</span>
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-outline-primary btn-sm" href="{{ route('globalItem.edit') }}">
                                            <i class="fa-solid fa-pen"></i></a>
                                        <!-- <button class="btn btn-outline-primary btn-sm"><i
                                                                                                                                                                                                                        class="fa-regular fa-eye"></i></button> -->
                                        <button class="btn btn-outline-primary btn-sm sa-confirm" data-id="" data-name=""><i
                                                class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="8"> No Data Found !</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-body-secondary">
                        <!-- Pagination or other footer content -->
                    </div>
                </div>

                <!-- Add Product Modal -->
                <div class="modal fade" id="Add" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="post" action="">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="product_name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="product_name" name="product_name"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="product_type" class="form-label">Type</label>
                                        <input type="text" class="form-control" id="product_type" name="product_type"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="brand" class="form-label">Brand</label>
                                        <input type="text" class="form-control" id="brand" name="brand" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="quality" class="form-label">Quality</label>
                                        <select class="form-control" id="quality" name="quality" required>
                                            <option value="Premium">Premium</option>
                                            <option value="Standard">Standard</option>
                                            <option value="Economy">Economy</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="mfg_state" class="form-label">Mfg. State</label>
                                        <input type="text" class="form-control" id="mfg_state" name="mfg_state" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="is_active" class="form-label">Active</label>
                                        <select class="form-control" id="is_active" name="is_active" required>
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Product</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection