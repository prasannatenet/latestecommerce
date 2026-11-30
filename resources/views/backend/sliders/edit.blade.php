@extends('layouts.app')
@section('content')

<div class="df-page-header">
    <h1 class="df-page-title">Edit Slide</h1>
    <nav class="df-breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span class="separator"><i class="bi bi-chevron-right"></i></span>
        <a href="{{ route('admin.sliders.index') }}">Sliders</a>
        <span class="separator"><i class="bi bi-chevron-right"></i></span>
        <span class="current">Edit</span>
    </nav>
</div>

@if($errors->any())
    <div class="df-alert df-alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="df-card">
    <div class="df-card-header">
        <h5 class="df-card-title"><i class="bi bi-images"></i> Slide Details</h5>
    </div>
    <div class="df-card-body">
        <form action="{{ route('admin.sliders.update', $slider) }}" method="POST" enctype="multipart/form-data" class="row g-4">
            @csrf
            @method('PUT')
            <div class="col-md-8">
                <label class="df-form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="df-form-control" value="{{ old('title', $slider->title) }}" required>
            </div>
            <div class="col-md-4">
                <label class="df-form-label">Sort Order</label>
                <input type="number" min="0" name="sort_order" class="df-form-control" value="{{ old('sort_order', $slider->sort_order) }}">
            </div>
            <div class="col-12">
                <label class="df-form-label">Subheading</label>
                <textarea name="subheading" rows="3" class="df-form-control">{{ old('subheading', $slider->subheading) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="df-form-label">Button CTA Text</label>
                <input type="text" name="button_text" class="df-form-control" value="{{ old('button_text', $slider->button_text) }}">
            </div>
            <div class="col-md-6">
                <label class="df-form-label">Button Link</label>
                <input type="url" name="button_link" class="df-form-control" value="{{ old('button_link', $slider->button_link) }}">
            </div>
            <div class="col-12">
                <label class="df-form-label">Desktop Slider Image</label>
                @if($slider->image_path)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $slider->image_path) }}" alt="{{ $slider->title }}" style="width:220px; height:110px; object-fit:cover; border-radius:8px; border:1px solid var(--df-border-color);">
                    </div>
                @endif
                <input type="file" name="image" class="df-form-control" accept="image/*">
                <p class="df-form-hint">Shown on larger screens. Leave empty to keep the current image.</p>
            </div>
            <div class="col-12">
                <label class="df-form-label">Mobile Slider Image <span class="text-muted">(optional)</span></label>
                @if($slider->mobile_image_path)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $slider->mobile_image_path) }}" alt="{{ $slider->title }} mobile preview" style="width:110px; height:150px; object-fit:cover; border-radius:8px; border:1px solid var(--df-border-color);">
                    </div>
                @endif
                <input type="file" name="mobile_image" class="df-form-control" accept="image/*">
                <p class="df-form-hint">Shown on phones and small screens. Leave empty to keep the current mobile image. If none is set, the desktop image is used.</p>
            </div>
            <div class="col-12">
                <label class="d-inline-flex align-items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
                    <span class="df-form-label mb-0">Active</span>
                </label>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="df-btn df-btn-primary"><i class="bi bi-check2-circle"></i> Update Slide</button>
                <a href="{{ route('admin.sliders.index') }}" class="df-btn df-btn-light"><i class="bi bi-arrow-left"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
