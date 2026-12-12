@extends('layouts.app')
@section('content')
<div class="gold small fw-bold">FINANCIAL REPORT</div><h2 class="serif mb-4">Laporan Pembayaran</h2><div class="card p-4 mb-3"><div class="muted">Total pembayaran terverifikasi</div><div class="stat gold">Rp {{ number_format($total,0,',','.') }}</div></div><div class="card p-3"><div class="table-responsive"><table class="table"><thead><tr><th>Tanggal</th><th>Booking</th><th>Jumlah</th><th>Metode</th><th>Status</th></tr></thead><tbody>@foreach($payments as $p)<tr><td>{{ $p->payment_date->format('d/m/Y') }}</td><td>#{{ $p->booking_id }}</td><td>Rp {{ number_format($p->amount,0,',','.') }}</td><td>{{ $p->method }}</td><td>{{ $p->status }}</td></tr>@endforeach</tbody></table></div>{{ $payments->links() }}</div>
@endsection
