@extends('layouts.admin')

@section('title', 'Board Settings')
@section('subtitle', 'Branding and TV refresh timing')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-md-6">
                <label class="form-label">Company name</label>
                <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $companyName) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tagline</label>
                <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $tagline) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Footer text</label>
                <input type="text" name="footer_text" class="form-control" value="{{ old('footer_text', $footerText) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">TV auto-refresh (seconds)</label>
                <input type="number" name="refresh_seconds" class="form-control" min="15" max="300" value="{{ old('refresh_seconds', $refreshSeconds) }}" required>
                <div class="form-text">Scope target: changes appear within 1 minute (use 60 or less).</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Rotation seconds (legacy)</label>
                <input type="number" name="rotation_seconds" class="form-control" min="5" max="60" value="{{ old('rotation_seconds', $rotationSeconds) }}" required>
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end">
                <a href="{{ route('board.show') }}" target="_blank" class="btn btn-outline-secondary">Preview TV</a>
                <button class="btn btn-tw">Save Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection
