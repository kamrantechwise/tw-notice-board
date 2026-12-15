@extends('layouts.admin')

@section('title', 'Card Content')
@section('subtitle', $section ? 'Editing: '.$section->label : 'Select a card section')

@section('actions')
    <a href="{{ route('admin.items.create', ['section' => $section?->key]) }}" class="btn btn-tw">Add Item</a>
@endsection

@section('content')
<div class="mb-3 d-flex flex-wrap gap-2">
    @foreach ($sections as $s)
        <a href="{{ route('admin.items.index', ['section' => $s->key]) }}"
           class="btn btn-sm {{ $section && $section->key === $s->key ? 'btn-tw' : 'btn-outline-secondary' }}">
            {{ $s->label }}
        </a>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th class="ps-3">Title</th>
                <th>Details</th>
                <th>Status</th>
                <th class="pe-3 text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td class="ps-3">
                        <strong>{{ $item->title }}</strong>
                        @if ($item->subtitle)
                            <div class="small text-secondary">{{ $item->subtitle }}</div>
                        @endif
                    </td>
                    <td class="small text-secondary" style="max-width:360px">
                        {{ \Illuminate\Support\Str::limit($item->body, 90) }}
                        @if ($item->item_date) · {{ $item->item_date->format('M j, Y') }} @endif
                        @if ($item->rating) · {{ $item->rating }}/5 @endif
                        @if (!is_null($item->percent)) · {{ $item->percent }}% @endif
                        @if ($item->status) · {{ $item->status }} @endif
                    </td>
                    <td>
                        @if ($item->is_active)
                            <span class="badge text-bg-success">Active</span>
                        @else
                            <span class="badge text-bg-secondary">Hidden</span>
                        @endif
                    </td>
                    <td class="pe-3 text-end">
                        <a href="{{ route('admin.items.edit', $item) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.items.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this item?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-link text-danger p-0 ms-2">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="ps-3 py-4 text-secondary">No items in this section yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($items->hasPages())
        <div class="p-3">{{ $items->links() }}</div>
    @endif
</div>
@endsection
