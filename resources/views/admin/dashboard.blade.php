@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Manage all TV cards for Technology Wisdom')

@section('actions')
    <a href="{{ route('admin.items.create') }}" class="btn btn-tw">Add Card Content</a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Visible cards</div>
            <div class="fs-2 fw-semibold text-tw">{{ $visibleCount }}/12</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Content items</div>
            <div class="fs-2 fw-semibold text-tw">{{ $itemCount }}</div>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Urgent banner</div>
            <div class="fw-semibold {{ $activeBanner ? 'text-danger' : 'text-secondary' }}">
                {{ $activeBanner?->message ?? 'No active urgent banner' }}
            </div>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">TV card sections</h2>
            <a href="{{ route('admin.sections.index') }}">Manage visibility</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th>Card</th>
                    <th>Items</th>
                    <th>On TV</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($sections as $section)
                    <tr>
                        <td><i class="bi {{ $section->icon }} me-2 text-tw"></i>{{ $section->label }}</td>
                        <td>{{ $section->items_count }}</td>
                        <td>
                            @if ($section->is_visible)
                                <span class="badge text-bg-success">Visible</span>
                            @else
                                <span class="badge text-bg-secondary">Hidden</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.items.index', ['section' => $section->key]) }}">Edit content</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
