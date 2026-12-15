@extends('layouts.admin')

@section('title', 'Board Settings')
@section('subtitle', 'Control branding and rotation for the TV display')

@section('content')
    <section class="panel form-panel">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="stack">
            @csrf
            @method('PUT')

            <label>
                Company name
                <input type="text" name="company_name" value="{{ old('company_name', $companyName) }}" required>
            </label>

            <label>
                Tagline
                <input type="text" name="tagline" value="{{ old('tagline', $tagline) }}" required>
            </label>

            <label>
                Footer text
                <input type="text" name="footer_text" value="{{ old('footer_text', $footerText) }}" required>
            </label>

            <div class="grid-2">
                <label>
                    Slide rotation (seconds)
                    <input type="number" name="rotation_seconds" min="5" max="60" value="{{ old('rotation_seconds', $rotationSeconds) }}" required>
                </label>
                <label>
                    Auto refresh (seconds)
                    <input type="number" name="refresh_seconds" min="15" max="300" value="{{ old('refresh_seconds', $refreshSeconds) }}" required>
                </label>
            </div>

            <div class="form-actions">
                <a href="{{ route('board.show') }}" target="_blank" class="btn secondary">Preview Board</a>
                <button type="submit" class="btn primary">Save Settings</button>
            </div>
        </form>
    </section>
@endsection
