@extends('layouts.app')

@section('title', 'Profile')

@section('page-title', 'User Profile')

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-xxl" id="kt_content_container">


        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('setting.store') }}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="card mb-5 mb-xl-10">
                <div class="card-body pt-9 pb-0">
                    <div class="d-flex flex-wrap flex-sm-nowrap">
                        <div class="me-7 mb-4">
                            <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                @if($setting->logo)
                                <img src="{{ asset('img-web/' . ($setting->logo ?? '')) }}" alt="image" id="logo-preview" class="object-fit-cover" />
                                @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($setting->title ?? 'LOGO') }}&background=random&size=150" alt="image" id="logo-preview" class="object-fit-cover" />
                                @endif

                                <label for="logo-upload" class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-white rounded-circle border border-4 border-body h-35px w-35px d-flex align-items-center justify-content-center cursor-pointer" data-bs-toggle="tooltip" title="Change avatar">
                                    <i class="ki-outline ki-pencil fs-2 text-primary"></i>
                                </label>
                                <input type="file" name="logo" id="logo-upload" class="d-none" accept=".png, .jpg, .jpeg" />
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <span class="fw-semibold text-gray-800 fs-1">Logo Website</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card mb-5 mb-xl-10">
                <div class="card-body pt-9 pb-0">
                    <div class="d-flex flex-wrap flex-sm-nowrap">
                        <div class="me-7 mb-4">
                            <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                @if($setting->favicon)
                                <img src="{{ asset('img-web/' . ($setting->favicon ?? '')) }}" alt="image" id="favicon-preview" class="object-fit-cover" />
                                @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($setting->title ?? 'FAVICON') }}&background=random&size=150" alt="image" id="favicon-preview" class="object-fit-cover" />
                                @endif

                                <label for="favicon-upload" class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-white rounded-circle border border-4 border-body h-35px w-35px d-flex align-items-center justify-content-center cursor-pointer" data-bs-toggle="tooltip" title="Change avatar">
                                    <i class="ki-outline ki-pencil fs-2 text-primary"></i>
                                </label>
                                <input type="file" name="favicon" id="favicon-upload" class="d-none" accept=".png, .jpg, .jpeg" />
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <span class="fw-semibold text-gray-800 fs-1">Favicon Website</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
                <div class="card-body p-9">
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Nama Website</label>
                        <div class="col-lg-8">
                            <input type="text" name="title" value="{{ $setting->title ?? '' }}" class="form-control form-control-lg form-control-solid" placeholder="Nama Website">
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Footer Website</label>
                        <div class="col-lg-8 fv-row">
                            <input type="text" name="footer" value="{{ $setting->footer ??  '' }}" class="form-control form-control-lg form-control-solid" placeholder="Footer Website">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex flex-wrap justify-content-end pt-10">
                        <button type="reset" class="btn btn-light btn-active-light-primary me-2">Discard</button>
                        <button type="submit" class="btn btn-primary" id="kt_profile_details_submit">Save Changes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const logoUpload = document.getElementById('logo-upload');
        const logoPreview = document.getElementById('logo-preview');

        if (logoUpload && logoPreview) {
            logoUpload.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        logoPreview.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const faviconUpload = document.getElementById('favicon-upload');
        const faviconPreview = document.getElementById('favicon-preview');

        if (faviconUpload && faviconPreview) {
            faviconUpload.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        faviconPreview.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush
@endsection