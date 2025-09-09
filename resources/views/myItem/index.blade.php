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
                                                <a href="{{ route('globalItem.edit', $item->myItemId) }}">
                                                    <h6 class=" fw-semibold mb-0">
                                                        {{ $item->myItemId }}
                                                    </h6>
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <h6 class="fw-semibold mb-0 text-start">{{ $item->myItemName }}</h6>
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
                                                <a class="btn btn-primary btn-sm"
                                                    href="{{ route('globalItem.edit', $item->myItemId) }}">
                                                    <i class="fa-solid fa-pen"></i></a>
                                                <button class="btn btn-outline-danger btn-sm sa-confirm" data-id="" data-name=""><i
                                                        class="fa-solid fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5"> No Data Found !</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-body-secondary pb-0">
                        <!-- {{ $myItem->links() }} -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection