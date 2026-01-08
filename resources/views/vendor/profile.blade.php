@extends('vendor.includes.main')
@push('title')
<title>Profile</title>
@endpush

@section('content')

<div id="layoutSidenav_content">
    <main>
        <form method="POST" action="{{url('vendor/profile')}}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="container p-4">
                @session('msg')
                <div class="alert alert-success">
                    {{ session('msg')}}
                </div>
                @endsession
                <div class="card p-4">
                    <div class="row">

                        <div class="col-xl-8 col-md-8">
                            <h4>Basic Information</h4>


                            <div class="row mt-3">

                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Identification Number</label>
                                    <input type="text" class="form-control" name="id_number" value="{{$vendor->id_number ?? ''}}">
                                    @error('id_number')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Business Name</label>
                                    <input type="text" class="form-control" name="business_name" value="{{$vendor->business_name ?? ''}}">
                                    @error('business_name')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" name="fullname" value="{{$vendor->fullname ?? ''}}">
                                    @error('fullname')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="{{$vendor->email ?? ''}}">

                                    @error('email')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" name="phone" value="{{$vendor->phone ?? ''}}">
                                    @error('phone')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                        <div class="col-xl-4 col-md-4 mt-5">
                            <div class="text-center">
                                <img src="{{asset('dashboard/assets/img/user.png')}}" style="width:155px;">
                                <div class="mt-3">
                                    <label for="image" class="form-label btn btn-dark">Choose Image</label>
                                    <input type="file" class="form-control d-none" name="profile_image" id="image">
                                </div>
                            </div>

                        </div>
                    </div>


                </div>

                <div class="card p-4 mt-4">
                    <div class="row">

                        <div class="col-xl-12 col-md-12">
                            <h4>Business Information</h4>


                            <div class="row mt-3">
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Business Type</label>
                                    <select class="form-select" name="business_type" aria-label="Default select example">
                                        <option selected>Select Business type</option>
                                        <option value="1">Sole Proprietor</option>
                                        <option value="2">Partnership</option>
                                        <option value="3">Corporation</option>
                                    </select>
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">GST No.</label>

                                    <input type="text" class="form-control" name="gst_number" value="{{$vendor->gst_number ?? ''}}">
                                    @error('gst_number')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Business Category</label>
                                    <input type="text" class="form-control" name="business_category" value="{{$vendor->bussiness_category ?? ''}}">
                                    @error('business_category')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>


                            </div>

                        </div>


                    </div>


                </div>

                <div class="card p-4 mt-4">
                    <div class="row">

                        <div class="col-xl-12 col-md-12">
                            <h4>Payment Information</h4>


                            <div class="row mt-3">
                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Bank Account Number</label>
                                    <input type="text" class="form-control" name="bank_account" value="{{$vendor->bank_account_no ?? ''}}">
                                    @error('bank_account')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Prefer Payment Method</label>
                                    <select class="form-select" name="payment_method" aria-label="Default select example">

                                        <option selected>Select Payment Method</option>
                                        <option value="1">PayPal</option>
                                        <option value="2">Bank Transfet</option>
                                        <option value="3">E wallet</option>
                                    </select>
                                    @error('payment_method')

                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-3">
                                    <button type="submit" class="btn btn-primary ">Save Changes</button>
                                </div>

                            </div>

                        </div>


                    </div>


                </div>

            </div>
        </form>
    </main>



    @endsection