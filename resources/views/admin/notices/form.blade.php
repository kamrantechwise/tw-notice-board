@extends('layouts.admin')

@section('title', $notice->exists ? 'Edit Notice' : 'Add Notice')
@section('subtitle', 'Notices appear on the public board when active and within schedule')

@section('content')
    <section class="panel form-panel">
        <form method="POST"
              action="{{ $notice->exists ? route('admin.notices.update', $notice) : route('admin.notices.store') }}"
              enctype="multipart/form-data"
              class="stack">
            @csrf
            @if ($notice->exists)
                @method('PUT')
            @endif

            <div class="grid-2">
                <label>
                    Title
                    <input type="text" name="title" value="{{ old('title', $notice->title) }}" required maxlength="180">
                </label>

                <label>
                    Category
                    <select name="category_id" required>
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $notice->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>

            <label>
                Body
                <textarea name="body" rows="7" required maxlength="5000">{{ old('body', $notice->body) }}</textarea>
            </label>

            <div class="grid-3">
                <label>
                    Priority
                    <select name="priority" required>
                        @foreach (['normal', 'important', 'urgent'] as $priority)
                            <option value="{{ $priority }}" @selected(old('priority', $notice->priority) === $priority)>
                                {{ ucfirst($priority) }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Starts at
                    <input type="datetime-local" name="starts_at"
                           value="{{ old('starts_at', optional($notice->starts_at)->format('Y-m-d\TH:i')) }}">
                </label>
                <label>
                    Ends at
                    <input type="datetime-local" name="ends_at"
                           value="{{ old('ends_at', optional($notice->ends_at)->format('Y-m-d\TH:i')) }}">
                </label>
            </div>

            <label>
                Image (optional)
                <input type="file" name="image" accept="image/*">
            </label>

            @if ($notice->image_url)
                <div class="image-preview">
                    <img src="{{ $notice->image_url }}" alt="Notice image">
                    <label class="checkbox">
                        <input type="checkbox" name="remove_image" value="1">
                        Remove current image
                    </label>
                </div>
            @endif

            <div class="checkbox-row">
                <label class="checkbox">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $notice->is_active ?? true))>
                    Active on board
                </label>
                <label class="checkbox">
                    <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $notice->is_pinned))>
                    Pin to top
                </label>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.notices.index') }}" class="btn secondary">Cancel</a>
                <button type="submit" class="btn primary">{{ $notice->exists ? 'Update Notice' : 'Create Notice' }}</button>
            </div>
        </form>
    </section>
@endsection
