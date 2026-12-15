@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Item' : 'Add Item')
@section('subtitle', 'Content appears on the matching TV card when active')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST"
              action="{{ $item->exists ? route('admin.items.update', $item) : route('admin.items.store') }}"
              enctype="multipart/form-data"
              class="row g-3">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="col-md-6">
                <label class="form-label">Card section</label>
                <select name="section_key" class="form-select" required>
                    @foreach ($sections as $section)
                        <option value="{{ $section->key }}" @selected(old('section_key', $item->section_key) === $section->key)>
                            {{ $section->label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Title / Name</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $item->title) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Subtitle (time, place, role…)</label>
                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $item->subtitle) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date</label>
                <input type="date" name="item_date" class="form-control" value="{{ old('item_date', optional($item->item_date)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sort order</label>
                <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Body / message</label>
                <textarea name="body" rows="4" class="form-control">{{ old('body', $item->body) }}</textarea>
            </div>

            <div class="col-md-3">
                <label class="form-label">Star rating (reviews)</label>
                <input type="number" name="rating" min="1" max="5" class="form-control" value="{{ old('rating', $item->rating) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Percent (KPI)</label>
                <input type="number" name="percent" min="0" max="100" class="form-control" value="{{ old('percent', $item->percent) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status (office updates)</label>
                <select name="status" class="form-select">
                    <option value="">—</option>
                    @foreach (['up', 'degraded', 'down'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $item->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Event type</label>
                <select name="event_type" class="form-select">
                    <option value="">—</option>
                    <option value="event" @selected(old('event_type', $item->meta['type'] ?? '') === 'event')>Event</option>
                    <option value="holiday" @selected(old('event_type', $item->meta['type'] ?? '') === 'holiday')>Holiday</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">KPI measures (one per line)</label>
                <textarea name="measures" rows="3" class="form-control">{{ old('measures', implode("\n", $item->meta['measures'] ?? [])) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Image / photo</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if ($item->image_url)
                    <div class="mt-2">
                        <img src="{{ $item->image_url }}" alt="" class="rounded" style="max-width:160px">
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                            <label class="form-check-label" for="remove_image">Remove image</label>
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $item->is_active ?? true))>
                    <label class="form-check-label" for="is_active">Active on TV</label>
                </div>
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end">
                <a href="{{ route('admin.items.index', ['section' => $item->section_key]) }}" class="btn btn-outline-secondary">Cancel</a>
                <button class="btn btn-tw">{{ $item->exists ? 'Update' : 'Create' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
