@php
use App\Models\Setting;
$setting = Setting::first();
@endphp
<div class="footer py-4 d-flex flex-lg-column" id="kt_footer">
    <div class="container-xxl d-flex flex-column flex-md-row flex-stack">
        <div class="text-dark order-2 order-md-1">
            <span class="text-gray-400 fw-semibold me-1">&copy;{{ date('Y') }} Created by</span>
            <a href="" target="_blank" class="text-muted text-hover-primary fw-semibold me-2 fs-6">{{ $setting->title }}</a>
        </div>
    </div>
</div>