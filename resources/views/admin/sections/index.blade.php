@extends('layouts.admin')

@section('title', 'TV Cards')
@section('subtitle', 'Show or hide any card on the office TV')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th class="ps-3">Card</th>
                    <th>Items</th>
                    <th>Active</th>
                    <th>Order</th>
                    <th>Label</th>
                    <th class="pe-3 text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($sections as $section)
                    <tr>
                        <td class="ps-3">
                            <i class="bi {{ $section->icon }} me-2 text-tw"></i>
                            <strong>{{ $section->label }}</strong>
                            <div class="small text-secondary">{{ $section->key }}</div>
                        </td>
                        <td>{{ $section->items_count }}</td>
                        <td>{{ $section->active_items_count }}</td>
                        <td>{{ $section->sort_order }}</td>
                        <td style="min-width:260px">
                            <form method="POST" action="{{ route('admin.sections.update', $section) }}" class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="label" class="form-control form-control-sm" value="{{ $section->label }}" required>
                                <input type="number" name="sort_order" class="form-control form-control-sm" style="width:80px" value="{{ $section->sort_order }}">
                                <button class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                        </td>
                        <td class="pe-3 text-end">
                            <form method="POST" action="{{ route('admin.sections.toggle', $section) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm {{ $section->is_visible ? 'btn-outline-secondary' : 'btn-tw' }}">
                                    {{ $section->is_visible ? 'Hide' : 'Show' }}
                                </button>
                            </form>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.items.index', ['section' => $section->key]) }}">Content</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
