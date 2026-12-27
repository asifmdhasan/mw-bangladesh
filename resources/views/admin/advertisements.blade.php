@extends('layouts.admin')
@section('title', 'Advertisement')
@section('page', 'Advertisement')
@section('content')
<div class="admin-page-heading"><div><span class="admin-kicker">SITE CONFIGURATION</span><h1>Advertisement</h1><p>Manage the header and footer banners independently.</p></div></div>
@foreach(['header' => ['Header advertisement', '728 × 90'], 'footer' => ['Footer advertisement', '970 × 250']] as $placement => [$label, $size])
    @php($key = $placement.'_ad')
    <div class="admin-panel p-4 mb-4">
        <div class="settings-section-title"><i class="bi bi-badge-ad"></i><div><h2>{{ $label }}</h2><p>{{ $placement === 'header' ? 'Between the site logo and search.' : 'Above THE MW LETTER.' }}</p></div></div>
        <form method="POST" action="{{ route('admin.advertisements.update', $placement) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="{{ $key }}">Banner image or GIF</label>
                    <input class="form-control" id="{{ $key }}" name="{{ $key }}" type="file" accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif" data-ad-input="{{ $placement }}">
                    <div class="form-text">Recommended size {{ $size }} px. JPG, JPEG, PNG, WebP or GIF. Maximum 5 MB.</div>
                    <div class="form-text" id="{{ $placement }}-dimensions" aria-live="polite"></div>
                    @error($key)<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="{{ $key }}_url">Destination URL (optional)</label>
                    <input class="form-control" id="{{ $key }}_url" name="{{ $key }}_url" type="url" maxlength="500" value="{{ old($key.'_url', $settings[$key.'_url'] ?? '') }}" placeholder="https://example.com">
                    @error($key.'_url')<div class="text-danger">{{ $message }}</div>@enderror
                    <label class="form-label mt-3" for="{{ $key }}_alt">Image description</label>
                    <input class="form-control" id="{{ $key }}_alt" name="{{ $key }}_alt" maxlength="160" value="{{ old($key.'_alt', $settings[$key.'_alt'] ?? '') }}" placeholder="Advertiser or campaign name">
                </div>
                <div class="col-12">
                    <img id="{{ $placement }}-preview" @if(!empty($settings[$key])) src="{{ asset($settings[$key]) }}" @else hidden @endif alt="Banner preview" style="max-width:100%;width:{{ $placement === 'header' ? '728' : '970' }}px;height:auto">
                </div>
            </div>
            <button class="btn btn-danger mt-3" type="submit">Save {{ $placement }} advertisement</button>
        </form>
        @if(!empty($settings[$key]))
            <form class="mt-2" method="POST" action="{{ route('admin.advertisements.delete', $placement) }}" onsubmit="return confirm('Delete this advertisement?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger" type="submit">Delete {{ $placement }} banner</button>
            </form>
        @endif
    </div>
@endforeach
<script>
document.querySelectorAll('[data-ad-input]').forEach(input => {
    const placement = input.dataset.adInput;
    const preview = document.getElementById(placement + '-preview');
    const dimensions = document.getElementById(placement + '-dimensions');
    const original = preview.getAttribute('src');
    let objectUrl;
    input.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        const file = input.files[0];
        if (!file) {
            if (original) preview.src = original;
            else preview.removeAttribute('src');
            preview.hidden = !original;
            dimensions.textContent = '';
            return;
        }
        objectUrl = URL.createObjectURL(file);
        preview.onload = () => { dimensions.textContent = 'Selected image: ' + preview.naturalWidth + ' × ' + preview.naturalHeight + ' px'; };
        preview.onerror = () => { dimensions.textContent = 'Unable to preview this image.'; };
        preview.src = objectUrl;
        preview.hidden = false;
    });
});
</script>
@endsection
