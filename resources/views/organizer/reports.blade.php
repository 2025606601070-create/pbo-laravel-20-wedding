@extends('layouts.app')
@section('content')
<div class="gold small fw-bold">FINANCIAL REPORT</div>
<h2 class="serif mb-4">Laporan Pembayaran</h2>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card p-4 mb-3">
  <div class="muted">Total pembayaran terverifikasi</div>
  <div class="stat gold">Rp {{ number_format($total,0,',','.') }}</div>
</div>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Booking</th>
          <th>Jumlah</th>
          <th>Metode</th>
          <th>Status</th>
          @if(auth()->user()?->isAdmin())
            <th>Aksi</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @forelse($payments as $p)
          <tr>
            <td>{{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('d/m/Y') : '-' }}</td>
            <td>#{{ $p->booking_id }}</td>
            <td>Rp {{ number_format($p->amount,0,',','.') }}</td>
            <td>{{ $p->method }}</td>
            <td>
              <span class="badge {{ $p->status==='Terverifikasi'?'text-bg-success':($p->status==='Ditolak'?'text-bg-danger':'text-bg-warning') }}">
                {{ $p->status }}
              </span>
            </td>
            @if(auth()->user()?->isAdmin())
              <td>
                @if($p->status !== 'Terverifikasi')
                  <form action="{{ route('manage.payments.verify', $p->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-success">Verifikasi</button>
                  </form>
                  @if($p->status !== 'Ditolak')
                    <form action="{{ route('manage.payments.reject', $p->id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                    </form>
                  @endif
                @else
                  <span class="badge text-bg-success">Terverifikasi</span>
                @endif
              </td>
            @endif
          </tr>
        @empty
          <tr>
            <td colspan="{{ auth()->user()?->isAdmin() ? 6 : 5 }}" class="text-center muted">Belum ada data pembayaran.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $payments->links() }}
</div>
@endsection