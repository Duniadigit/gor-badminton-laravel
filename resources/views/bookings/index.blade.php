@extends('layouts.app')

@section('content')
<h2 class="mb-3">📋 Daftar Booking</h2>

<div class="table-responsive">
<table class="table table-bordered table-hover">
    <thead class="table-success">
        <tr>
            <th>No</th>
            <th>Lapangan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Durasi</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse($bookings as $i => $b)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $b->court->name }}</td>
            <td>{{ $b->date }}</td>
            <td>{{ $b->start_time }} – {{ $b->end_time }}</td>
            <td>{{ $b->duration }} jam</td>
            <td>Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
            <td>
                <span class="badge
                    @if($b->status === 'confirmed') bg-success
                    @elseif($b->status === 'pending') bg-warning text-dark
                    @elseif($b->status === 'cancelled') bg-danger
                    @else bg-secondary @endif">
                    {{ $b->status }}
                </span>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center">Belum ada data booking.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
