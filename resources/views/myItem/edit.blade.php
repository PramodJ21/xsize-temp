@extends('layouts.app')

@session('customCss')
    <link rel="stylesheet" href="{{ asset('assets/libs/autocomplete/jquery-ui.min.css') }}">
@endsession
@session('customJs')
    <script src="{{ asset('assets/libs/autocomplete/jquery-ui.min.js') }}"></script>
@endsession

@section('content')
    <div class="container-fluid px-5 {{ Auth::guard('admin')->user()->userType == 'user' ? 'nosidebar' : '' }}"
        style="max-width: -webkit-fill-available;">
        <div class="row">
            <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="fw-semibold mb-0">Edit New My Item</h4>
                        </div>
                        <div class="col-3">
                            <div class="text-end">
                                <a href="{{ route('myItem') }}" class="btn btn-info btn-sm">
                                    Cancle
                                </a>
                                <button type="submit" class="btn btn-success btn-sm" id="submit-Btn" form="myItemForm">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if(session('success'))
                <div class=" alert alert-success alert-dismissible fade show mt-2" role="alert">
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
            <form method="POST" action="{{ route('myItem.update', $gItemId) }}" enctype="multipart/form-data"
                id="myItemForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="entryType" value="edit">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Id <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm fetchItem" id="Id"
                                                name="Id" value="{{ old('Id') }}" required
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm fetchItem" id="Name"
                                                name="name" value="{{ old('name') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="type" class="form-label">Type <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm fetchItem" id="Type"
                                                name="type" value="{{ old('type') }}" required disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="brand" class="form-label">Brand <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm fetchItem" id="Brand"
                                                name="brand" value="{{ old('brand') }}" required disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="quality" class="form-label">Quality <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm fetchItem" id="Quality"
                                                name="quality" value="{{ old('quality') }}" required disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body p-2">
                                <table class="table  text-center">
                                    <thead>
                                        <tr class="table-primary">
                                            <th scope="col" class="text-nowrap">Sr No</th>
                                            <th scope="col" class="text-nowrap">SCM Code</th>
                                            <th scope="col" class="text-nowrap">Size</th>
                                            <th scope="col" class="text-nowrap">Relation</th>
                                            <th scope="col" class="text-nowrap">Purchase Rate</th>
                                            <th scope="col" class="text-nowrap">Sale Rate</th>
                                            <th scope="col" class="text-nowrap">Opening Stock</th>
                                            <th scope="col" class="text-nowrap">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('customJs')
    <script>
        const gItemId = {{ $gItemId }};
    </script>
    <script src="{{ asset('assets/js/mitem.js') }}"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
@endsection