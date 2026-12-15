@extends('layouts.admin')

@section('title', 'Notices')
@section('subtitle', 'Create and schedule content for the office display')

@section('actions')
    <a href="{{ route('admin.notices.create') }}" class="btn primary">Add Notice</a>
@endsection

@section('content')
    <form method="GET" class="filters">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search notices...">
        <select name="priority">
            <option value="">All priorities</option>
            @foreach (['normal', 'important', 'urgent'] as $priority)
                <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ ucfirst($priority) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn secondary">Filter</button>
    </form>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notices as $notice)
                        <tr>
                            <td>
                                <strong>{{ $notice->title }}</strong>
                                <div class="muted small">{{ \Illuminate\Support\Str::limit(strip_tags($notice->body), 70) }}</div>
                            </td>
                            <td>
                                <span class="chip" style="--chip: {{ $notice->category?->color ?? '#0156D1' }}">
                                    {{ $notice->category?->name }}
                                </span>
                            </td>
                            <td><span class="priority {{ $notice->priority }}">{{ $notice->priority_label }}</span></td>
                            <td class="small">
                                {{ optional($notice->starts_at)->format('M j') ?? 'Now' }}
                                →
                                {{ optional($notice->ends_at)->format('M j, Y') ?? 'No end' }}
                            </td>
                            <td>
                                {{ $notice->is_active ? 'Active' : 'Hidden' }}
                                @if ($notice->is_pinned) · Pinned @endif
                            </td>
                            <td class="row-actions">
                                <a href="{{ route('admin.notices.edit', $notice) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.notices.destroy', $notice) }}" onsubmit="return confirm('Delete this notice?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No notices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $notices->links() }}</div>
    </section>
@endsection
