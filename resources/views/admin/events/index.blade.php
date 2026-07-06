@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Manajemen Event</h3>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">Tambah Event</a>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <form action="{{ route('admin.events.index') }}" method="GET" class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <select name="name" class="form-select">
                        <option value="">Semua nama event</option>
                        @foreach($eventOptions as $option)
                            <option value="{{ $option->name }}" @selected(($name ?? '') === $option->name)>{{ $option->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="date" class="form-select">
                        <option value="">Semua tanggal</option>
                        @foreach($dateOptions as $option)
                            <option value="{{ $option['value'] }}" @selected(($date ?? '') === $option['value'])>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    @if(!empty($name) || !empty($date))
                        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </div>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead><tr><th>Banner</th><th>Nama</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>@if($event->banner)<img src="{{ asset('storage/'.$event->banner) }}" width="90">@else - @endif</td>
                            <td>{{ $event->name }}</td>
                            <td>{{ $event->display_date_time }}</td>
                            <td>{{ $event->location }}</td>
                            <td>{{ $event->status }}</td>
                            <td>
                                <a href="{{ route('admin.events.show',$event) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('admin.events.edit',$event) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.events.destroy',$event) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Belum ada event.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination-shell">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
