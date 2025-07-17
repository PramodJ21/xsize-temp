@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('content')


<div class="container-fluid px-5" style="max-width: fit-content">

    <div class="row">

        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-0">Add New Global Item</h4>

                    </div>
                    <div class="col-3">
                        <div class="text-center">
                            <a href="{{ route('globalItem.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-left"></i> Back
                            </a>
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

        <div class="card">
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name" class="form-label"> Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="name" name="name" value="{{ old('name') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="quality" class="form-label">Quality <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" id="quality" name="quality" required>
                                    <option value="">Select Quality</option>
                                    <option value="Indian">Indian</option>
                                    <option value="Imported">Imported</option>
                                </select>
                            </div>


                          
                        </div>

                        <div class="col-md-4">

                        
                            <div class="mb-3">
                                <label for="type" class="form-label"> Type <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" id="type" name="type" required>
                                    <option value="">Select Type</option>
                                    <option value="Wines">Wines</option>
                                    <option value="Spirits">Spirits</option>
                                    <option value="Fermented Liquors">Fermented Liquors</option>
                                    <option value="Mild Liquors ">Mild Liquors </option>
                                    <option value="Country Liquors  ">Country Liquors </option>
                                </select>
                            </div>


                            <div class="mb-3">
                                <label for="mfg_state" class="form-label">Mfg State <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="mfg_state" name="mfg_state" value="{{ old('mfg_state') }}" required>
                            </div>

                        
                        </div>
                        <div class="col-md-4">
                              <div class="mb-3">
                                <label for="brand" class="form-label">Brand <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="brand" name="brand" value="{{ old('brand') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="is_active" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" id="is_active" name="is_active" required>
                                    <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <table class="table">
                        <thead>
                            <tr class="table-primary">
                                <th scope="col">Sr No</th>
                                <th scope="col">SCM Code</th>
                                <th scope="col">Size</th>
                                <th scope="col">Purchase Unit</th>
                                <th scope="col">Sale Unit</th>
                                <th scope="col">Relation</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>1</th>
                                <td>Mark</td>
                                <td>Otto</td>
                                <td>@mdo</td>
                                <td>Mark</td>
                                <td>Otto</td>
                                <td>@mdo</td>

                            </tr>

                        </tbody>
                    </table>



                    <div class="d-flex justify-content-end mt-4">
                        <button type="reset" class="btn btn-light-danger me-3">Reset</button>
                        <button type="submit" class="btn btn-primary">Save </button>
                    </div>
                </form>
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