@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('content')
    <div class="container-fluid px-5">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-0">Roles</h4>
                    </div>
                    <div class="col-3">
                        <div class="text-center">
                            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Add"
                                href="javascript:void(0)"><i class="ti ti-plus"></i> Add New Role</a>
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
                    <form method="post" enctype="multipart/form-data" action="{{ route('roles.update', $role->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3 col-4">
                            <label for="name" class="form-label">Role Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}"
                                class="form-control" aria-describedby="emailHelp">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            @if ($permission->isNotEmpty())
                                @foreach ($permission as $key => $p)
                                    <div class="col-md-3 mb-2">
                                        <div class="form-check">
                                            <input {{ ($hasPermissions->contains($p->name)) ? 'checked' : '' }} type="checkbox"
                                                class="form-check-input" name="permission[]" value="{{ $p->name }}"
                                                id="perm-{{ $key }}">
                                            <label class="form-check-label" for="perm-{{ $key }}">{{ $p->name }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <h4>No Data Found!</h4>
                                </div>
                            @endif
                        </div>
                        <div class="">
                            <!-- <button type="button" class="btn btn-secondary me-2" >No</button> -->
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('customJs')
@endsection