@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('content')
<div class="container-fluid px-5 " style="max-width: -webkit-fill-available;">
    <div class="row">
        <div class="card bg-info-subtle header-card shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-3">
                        <h4 class="fw-semibold mb-0">Sale</h4>

                        <div class="row mb-1 align-items-center">
                            <div class="col-6">
                                <div class="me-3"><small class="text-dark">ID: #12345</small></div>

                                <div class="me-3"><small class="text-dark">Date: 2023-11-15</small></div>


                            </div>
                            <div class="col-6">
                                <div class="me-3"><small class="text-dark">Enter By: John</small></div>


                                <div><small class="text-dark">Modified By: Jane</small></div>
                            </div>
                        </div>

                    </div>

                    <div class="col-9 text-end">
                        <div class="d-flex justify-content-end">

                            <div class="d-flex">
                                <a href="{{ route('sale.edit') }}" class="btn btn-sm btn-danger ms-2" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-danger ms-2" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-danger ms-2" title="PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-danger ms-2" title="Excel">
                                    <i class="fas fa-file-excel"></i>
                                </a>
                            </div>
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
                            <tr class="table-primary">
                                <th scope="col">Sr.No</th>
                                <th scope="col">Item</th>
                                <th scope="col">Size</th>
                                <th scope="col">Rate</th>
                                <th scope="col">Free QTY</th>
                                <th scope="col">Sale QTY</th>
                                <th scope="col">Total</th>


                            </tr>
                        </thead>
                        <tbody>
                            <tr class="productRow">
                                <td class="text-center">
                                    <h6 class="fw-semibold mb-0">1</h6>
                                </td>

                                <td class="text-center">
                                    <p class="mb-0 fw-normal">12-21-25</p>
                                </td>
                                <td class="text-center">
                                    <p class="mb-0 fw-normal">23-24-25</p>
                                </td>
                                <td class="text-center">
                                    <p class="mb-0 fw-normal">Indian</p>
                                </td>
                                <td class="text-center">
                                    <p class="mb-0 fw-normal">12-21-25</p>
                                </td>
                                <td class="text-center">
                                    <p class="mb-0 fw-normal">23-24-25</p>
                                </td>
                                <td class="text-center">
                                    <p class="mb-0 fw-normal">Indian</p>
                                </td>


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
                                    <input type="text" class="form-control" id="product_name" name="product_name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="product_type" class="form-label">Type</label>
                                    <input type="text" class="form-control" id="product_type" name="product_type" required>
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

            <!-- Edit Product Modal -->
            <div class="modal fade" id="edit" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" action="">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <input type="hidden" name="product_id" id="edit_product_id" value="">
                                <div class="mb-3">
                                    <label for="edit_product_name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="edit_product_name" name="product_name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_product_type" class="form-label">Type</label>
                                    <input type="text" class="form-control" id="edit_product_type" name="product_type" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_brand" class="form-label">Brand</label>
                                    <input type="text" class="form-control" id="edit_brand" name="brand" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_quality" class="form-label">Quality</label>
                                    <select class="form-control" id="edit_quality" name="quality" required>
                                        <option value="Premium">Premium</option>
                                        <option value="Standard">Standard</option>
                                        <option value="Economy">Economy</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_mfg_state" class="form-label">Mfg. State</label>
                                    <input type="text" class="form-control" id="edit_mfg_state" name="mfg_state" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_is_active" class="form-label">Active</label>
                                    <select class="form-control" id="edit_is_active" name="is_active" required>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    // JavaScript to handle edit modal population (example)
    document.addEventListener('DOMContentLoaded', function() {
        // When edit button is clicked, populate the modal with data
        $('[data-bs-target="#edit"]').on('click', function() {
            var row = $(this).closest('tr');
            var productId = row.find('td:eq(0) h6').text().trim();
            var productName = row.find('td:eq(1) h6').text().trim();
            var productType = row.find('td:eq(2) p').text().trim();
            var brand = row.find('td:eq(3) p').text().trim();
            var quality = row.find('td:eq(4) p').text().trim();
            var mfgState = row.find('td:eq(5) p').text().trim();
            var isActive = row.find('td:eq(6) span').text().trim() === 'Yes' ? '1' : '0';

            $('#edit_product_id').val(productId);
            $('#edit_product_name').val(productName);
            $('#edit_product_type').val(productType);
            $('#edit_brand').val(brand);
            $('#edit_quality').val(quality);
            $('#edit_mfg_state').val(mfgState);
            $('#edit_is_active').val(isActive);
        });
    });
</script>
@endsection