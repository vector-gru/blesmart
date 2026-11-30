@extends('layouts.admin')

@section('title', 'Edit — ' . $page->title)

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"
        integrity="sha384-cPa8kzsYWhqpAfWOLWYIw3V0BhPi/m3lrd8tBTPxr2NrYCHRVZ7xy1cEoRGOM/03" crossorigin="anonymous">
    <style>
        #quill-editor {
            min-height: 420px;
            font-size: 15px;
        }

        .ql-toolbar {
            border-radius: 4px 4px 0 0;
        }

        .ql-container {
            border-radius: 0 0 4px 4px;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit: {{ $page->title }}</h2>
        <div class="d-flex gap-2">
            @php
                $previewRoute = match ($page->slug) {
                    'privacy-policy', 'terms-conditions' => route('privacy-terms'),
                    'about-us', 'delivery-info' => route('about-delivery'),
                    default => route('home'),
                };
            @endphp
            <a href="{{ $previewRoute }}" target="_blank" class="btn btn-outline-secondary">
                <i class="fas fa-external-link-alt me-1"></i> Preview
            </a>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" id="page-form">
        @csrf @method('PATCH')

        <div class="card mb-3">
            <div class="card-body">
                <label class="form-label fw-semibold">Page Title</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $page->title) }}" required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Content</span>
                <small class="text-muted">Use the toolbar to format text. HTML is saved directly.</small>
            </div>
            <div class="card-body p-0">
                {{-- Quill editor container --}}
                <div id="quill-editor">{!! old('content', $page->content) !!}</div>
            </div>
        </div>

        {{-- Hidden textarea that receives Quill's HTML on submit --}}
        <textarea name="content" id="content-hidden" style="display:none;"></textarea>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-1"></i> Save Changes
            </button>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"
        integrity="sha384-QUJ+ckWz1M+a7w0UfG1sEn4pPrbQwSxGm/1TIPyioqXBrwuT9l4f9gdHWLDLbVWI"
        crossorigin="anonymous"></script>
    <script>
        var quill = new Quill('#quill-editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link'],
                    ['clean']
                ]
            }
        });

        document.getElementById('page-form').addEventListener('submit', function () {
            document.getElementById('content-hidden').value = quill.root.innerHTML;
        });
    </script>
@endpush