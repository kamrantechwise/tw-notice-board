@extends('layouts.admin')

@section('title', 'Urgent Banner')
@section('subtitle', 'Red banner across the top of the TV screen')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.banner.update') }}" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-12">
                <label class="form-label">Banner message</label>
                <input type="text" name="message" class="form-control" maxlength="255" value="{{ old('message', $banner->message) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Starts at</label>
                <input type="datetime-local" name="starts_at" class="form-control"
                       value="{{ old('starts_at', optional($banner->starts_at)->format('Y-m-d\TH:i')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ends at</label>
                <input type="datetime-local" name="ends_at" class="form-control"
                       value="{{ old('ends_at', optional($banner->ends_at)->format('Y-m-d\TH:i')) }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $banner->is_active))>
                    <label class="form-check-label" for="is_active">Show on TV</label>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-danger">Save Urgent Banner</button>
            </div>
        </form>
    </div>
</div>
@endsection
