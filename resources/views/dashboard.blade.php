@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="gold small fw-bold">WEDDING OVERVIEW</div><h2 class="serif">Dashboard</h2><div class="muted">Selamat datang, {{ auth()->user()->name }}. Kelola momen istimewa dengan terorganisir.</div></div><span class="badge rounded-pill text-bg-light p-3">{{ now()->format('d M Y') }}</span></div>
<div class="row g-3 mb-4">
@foreach([['Total Pengantin',$couples],['Paket Pernikahan',$packages],['Vendor Rekanan',$vendors],['Total Booking',$bookings],['Checklist Selesai',$tasksDone]] as $stat)
<div class="col-md"><div class="card p-3 h-100"><div class="muted small">{{ $stat[0] }}</div><div class="stat serif">{{ $stat[1] }}</div></div></div>
@endforeach
</div>
<div class="row g-3"><div class="col-lg-8"><div class="card p-4"><h5 class="serif mb-3">Booking Terbaru</h5><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Pasangan</th><th>Paket</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>@forelse($latest as $b)<tr><td>{{ $b->couple->bride_name }} & {{ $b->couple->groom_name }}</td><td>{{ $b->weddingPackage->name }}</td><td>{{ $b->event_date->format('d/m/Y') }}</td><td><span class="badge text-bg-light">{{ $b->status }}</span></td></tr>@empty<tr><td colspan="4" class="text-center muted">Belum ada booking.</td></tr>@endforelse</tbody></table></div></div></div><div class="col-lg-4"><div class="card p-4 h-100"><div class="gold small fw-bold">FINANCIAL SUMMARY</div><h5 class="serif mt-2">Pembayaran Terverifikasi</h5><div class="stat gold">Rp {{ number_format($revenue,0,',','.') }}</div><p class="muted small">Akumulasi pembayaran yang sudah diverifikasi.</p><a class="btn btn-gold mt-auto" href="/reports">Lihat Laporan</a></div></div></div>
@endsection
