@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your Technology Wisdom notice board')

@section('actions')
    <a href="{{ route('admin.notices.create') }}" class="btn primary">Add Notice</a>
@endsection

@section('content')
    <div class="stat-grid">
        <article class="stat-card">
            <span>Total notices</span>
            <strong>{{ $totalNotices }}</strong>
        </article>
        <article class="stat-card">
            <span>Live on board</span>
            <strong>{{ $activeNotices }}</strong>
        </article>
        <article class="stat-card urgent">
            <span>Urgent</span>
            <strong>{{ $urgentNotices }}</strong>
        </article>
        <article class="stat-card">
            <span>Categories</span>
            <strong>{{ $categoriesCount }}</strong>
        </article>
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2>Recent notices</h2>
            <a href="{{ route('admin.notices.index') }}">View all</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentNotices as $notice)
                        <tr>
                            <td>
                                <strong>{{ $notice->title }}</strong>
                                @if ($notice->is_pinned)
                                    <span class="chip muted">Pinned</span>
                                @endif
                            </td>
                            <td>
                                <span class="chip" style="--chip: {{ $notice->category?->color ?? '#0156D1' }}">
                                    {{ $notice->category?->name }}
                                </span>
                            </td>
                            <td><span class="priority {{ $notice->priority }}">{{ $notice->priority_label }}</span></td>
                            <td>{{ $notice->is_active ? 'Active' : 'Hidden' }}</td>
                            <td><a href="{{ route('admin.notices.edit', $notice) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No notices yet. Create your first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
