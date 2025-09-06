@extends('layouts.app')
@section('customCss')
    <link rel="stylesheet" href="{{ asset('assets/libs/select2/dist/css/select2.min.css') }}">
@endsection
@section('content')
    <div class="container-fluid px-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-semibold text-dark">Change Company</h2>
            </div>
        </div>
        <div class="row px-5">
            <div class="col-md-6 col-lg-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="{{ route('changeCompany.store') }}" method="POST">
                            @csrf
                            <div class="mb-3 row">
                                <label class="col-md-2 col-form-label">Current Company</label>
                                <div class="col-md-10 align-self-center">
                                    <h5 class="mb-0 ms-3">
                                        {{ session('hotelName') ?? '-' }}
                                    </h5>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="example-month-input2" class="col-md-2 col-form-label">New Company</label>
                                <div class="col-md-10">
                                    <select class="form-select col-12 select2" id="example-month-input2" name="hotelId"
                                        required>
                                        <option value="" selected disabled>Choose...</option>
                                        @foreach($hotels as $hotel)
                                            <option value="{{ $hotel->hotelId }}">
                                                {{ $hotel->hotelName }} ({{ $hotel->licenceNo }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('customJs')
    <script src="{{ asset('assets/libs/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/select2.init.js') }}"></script>
@endsection