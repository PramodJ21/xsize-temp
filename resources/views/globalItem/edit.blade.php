@extends('layouts.app')

@section('content')
    <div class="container-fluid px-5 {{ Auth::guard('admin')->user()->userType == 'user' ? 'nosidebar' : '' }}"
        style="max-width: -webkit-fill-available;">
        <div class="row">
            <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="fw-semibold mb-0">Edit Global Item</h4>

                        </div>
                        <div class="col-3">
                            <div class="text-end">
                                <a href="{{ route('globalItem.index') }}" class="btn btn-info btn-sm">
                                    Back
                                </a>
                                <a href="javascript:void(0);" onclick="document.getElementById('globalItemForm').submit();"
                                    class="btn btn-success btn-sm">
                                    Submit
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
            <form method="POST" action="{{ route('globalItem.update', $gItemId) }}" enctype="multipart/form-data"
                id="globalItemForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="entryType" value="edit">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label"> Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" id="name" name="name"
                                                value="{{ old('name') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="type" class="form-label"> Type <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select form-select-sm" id="type" name="type" required>
                                                <option value="">Select Type</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="brand" class="form-label">Brand <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select form-select-sm" id="brand" name="brand" required>
                                                <option value="">Select Brand</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="quality" class="form-label">Quality <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select form-select-sm" id="quality" name="quality" required>
                                                <option value="">Select Quality</option>
                                                <option value="1">Imported</option>
                                                <option value="2">Indian</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body p-2">
                                <table class="table ">
                                    <thead>
                                        <tr class="table-primary">
                                            <th scope="col">Sr No</th>
                                            <th scope="col">SCM Code</th>
                                            <th scope="col">Size</th>
                                            <th scope="col">Case</th>
                                            <th scope="col">Purchase Unit</th>
                                            <th scope="col">Sale Unit</th>
                                            <th scope="col">Relation</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody">
                                        <tr id="row">
                                            <td>#</td>
                                            <td class="px-1">
                                                <div class="">
                                                    <input type="text" class="form-control form-control-sm" id="code"
                                                        required />
                                                </div>
                                            </td>
                                            <td class="px-1">
                                                <div class="">
                                                    <input type="text"
                                                        class="form-control form-control-sm size-autocomplete"
                                                        placeholder="Type size..." id="size">
                                                    {{--
                                                    <select type="text" class="form-control form-control-sm"
                                                        placeholder="Type size..." id="size">
                                                        Option</select>
                                                    --}}
                                                </div>
                                            </td>
                                            <td class="px-1">
                                                <div class="">
                                                    <select class="form-select form-select-sm" id="case">
                                                        <option value="0">select</option>
                                                        <option value="1">CAN</option>
                                                        {{--
                                                        <option value="case">case</option>
                                                        --}}
                                                    </select>
                                                </div>
                                            </td>
                                            <td class="px-1">
                                                <div class="">
                                                    <select class="form-select form-select-sm" id="punit" disabled>
                                                        <option>select</option>
                                                        <option value="1">Peg</option>
                                                        <option value="2">Bottle</option>
                                                        <option value="3">Millilitre</option>
                                                        <option value="4">Glass</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td class="px-1">
                                                <div class="">
                                                    <select class="form-select form-select-sm" id="sunit" disabled>
                                                        <option>select</option>
                                                        <option value="1">Peg</option>
                                                        <option value="2">Bottle</option>
                                                        <option value="3">Millilitre</option>
                                                        <option value="4">Glass</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td class="px-1" style="width:10%">
                                                <div class="">
                                                    <input type="text" class="form-control form-control-sm" id="relation"
                                                        disabled />
                                                </div>
                                            </td>
                                            <td class="text-nowrap">
                                                <input class="btn btn-primary btn-sm" value="Add" type="button" id="add_btn"
                                                    onclick="add()">
                                                <input class="btn btn-info btn-sm" value="Modify" type="button"
                                                    id="modify_btn" name="modify_btn" onclick="modify()"
                                                    disabled="disabled">
                                            </td>
                                        </tr>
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
    <script src="{{ asset('assets/js/gitem.js') }}"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
@endsection