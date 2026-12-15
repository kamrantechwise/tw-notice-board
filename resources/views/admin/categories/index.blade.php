@extends('layouts.admin')

@section('title', 'Categories')
@section('subtitle', 'Organize notices with brand-colored labels')

@section('content')
    <div class="grid-2 stretch">
        <section class="panel">
            <div class="panel-head">
                <h2>Existing categories</h2>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Color</th>
                            <th>Notices</th>
                            <th>Order</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>
                                    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="inline-edit">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $category->name }}" required>
                                        <input type="color" name="color" value="{{ $category->color }}">
                                        <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0">
                                        <button type="submit" class="btn secondary small">Save</button>
                                    </form>
                                </td>
                                <td><span class="swatch" style="background: {{ $category->color }}"></span></td>
                                <td>{{ $category->notices_count }}</td>
                                <td>{{ $category->sort_order }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Add category</h2>
            </div>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="stack">
                @csrf
                <label>
                    Name
                    <input type="text" name="name" required maxlength="80">
                </label>
                <label>
                    Color
                    <input type="color" name="color" value="#0156D1">
                </label>
                <label>
                    Sort order
                    <input type="number" name="sort_order" value="0" min="0">
                </label>
                <button type="submit" class="btn primary">Create Category</button>
            </form>
        </section>
    </div>
@endsection
