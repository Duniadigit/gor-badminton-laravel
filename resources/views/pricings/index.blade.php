@extends('layouts.app')

@section('content')
<h2 class="mb-3">💰 Daftar Harga Sewa</h2>

<div class="table-responsive">
<table class="table table-bordered">
    <thead class="table-success">
        <tr>
            <th>No</th>
            <th>Periode</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Harga/Jam</th>
        </tr>
    </thead>
    <tbody>
    @forelse($pricings as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td><strong>{{ $p->period }}</strong></td>
            <td>{{ $p->start_time }}</td>
            <td>{{ $p->end_time }}</td>
            <td>Rp {{ number_format($p->price_per_hour, 0, ',', '.') }}/jam</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center">Belum ada data harga.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
