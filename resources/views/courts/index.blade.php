@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>🏸 Daftar Lapangan</h2>
</div>

<div class="row">
    @forelse($courts as $court)
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $court->name }}</h5>
                <p class="card-text text-muted">{{ $court->description }}</p>
                <span class="badge
                    @if($court->status === 'available')
                        bg-success
                    @else
                        bg-danger
                    @endif">
                    {{ $court->status === 'available' ? 'Tersedia' : 'Maintenance' }}
                </span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-warning">Belum ada data lapangan.</div>
    </div>
    @endforelse
</div>
@endsection
