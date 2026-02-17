@extends('layouts.app')

@section('title', 'Profile')

@section('page-title', 'Edit Profile')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-xxl" id="kt_content_container">
        <form action="{{ route('profile.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-5 mb-xl-10">
                <div class="card-body pt-9 pb-0">
                    <div class="d-flex flex-wrap flex-sm-nowrap">
                        <div class="me-7 mb-4">
                            <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                @if(Auth::user()->photo)
                                <img src="{{ asset('photo-user/' . Auth::user()->photo) }}" alt="image" id="avatar-preview" class="object-fit-cover" />
                                @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&size=150" alt="image" id="avatar-preview" class="object-fit-cover" />
                                @endif

                                <label for="photo-upload" class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-white rounded-circle border border-4 border-body h-35px w-35px d-flex align-items-center justify-content-center cursor-pointer" data-bs-toggle="tooltip" title="Change avatar">
                                    <i class="ki-outline ki-pencil fs-2 text-primary"></i>
                                </label>
                                <input type="file" name="photo" id="photo-upload" class="d-none" accept=".png, .jpg, .jpeg" />
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-2">
                                        <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">{{ Auth::user()->name }}</a>
                                        <a href="#">
                                            <i class="ki-outline ki-verify fs-1 text-primary"></i>
                                        </a>
                                    </div>

                                    <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                        <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                            <i class="ki-outline ki-profile-circle fs-4 me-1"></i>{{ Auth::user()->position ?? 'Member' }}
                                        </a>

                                    </div>

                                    <div class="d-flex my-4">
                                        <a href="{{ route('profile.index') }}" class="btn btn-sm btn-light me-2">Cancel</a>
                                        <button type="submit" class="btn btn-sm btn-primary">Save Changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
                        <li class="nav-item mt-2">
                            <a class="nav-link text-active-primary ms-0 me-10 active" href="#">Edit Profile</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card mb-5 mb-xl-10">
                <div class="card-header cursor-pointer">
                    <div class="card-title m-0">
                        <h3 class="fw-bold m-0">Edit Profile Details</h3>
                    </div>
                </div>

                <div class="card-body p-9">
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Full Name</label>
                        <div class="col-lg-8">
                            <div class="row">
                                <div class="col-lg-12 fv-row">
                                    <input type="text" name="name" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Full name" value="{{ old('name', Auth::user()->name) }}" required />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Email</label>
                        <div class="col-lg-8 fv-row">
                            <input type="email" name="email" class="form-control form-control-lg form-control-solid" placeholder="Email address" value="{{ old('email', Auth::user()->email) }}" required />
                        </div>
                    </div>

                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Position</label>
                        <div class="col-lg-8 fv-row">
                            <input type="text" name="position" class="form-control form-control-lg form-control-solid" placeholder="Position" value="{{ old('position', Auth::user()->position) }}" disabled>
                        </div>
                    </div>

                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-semibold fs-6">Address</label>
                        <div class="col-lg-8 fv-row">
                            <textarea name="address" class="form-control form-control-lg form-control-solid" rows="3" placeholder="Address">{{ old('address', Auth::user()->address) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end py-6 px-9">
                    <a href="{{ route('profile.index') }}" class="btn btn-light btn-active-light-primary me-2">Discard</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const photoUpload = document.getElementById('photo-upload');
        const avatarPreview = document.getElementById('avatar-preview');

        if (photoUpload && avatarPreview) {
            photoUpload.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarPreview.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush
@endsection