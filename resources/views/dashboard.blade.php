@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="gold small fw-bold">{{ auth()->user()->isAdmin() ? 'ADMINISTRATOR' : 'AREA KONSUMEN' }}</div>
        <h2 class="serif">Dashboard {{ auth()->user()->isAdmin() ? 'Admin' : 'Konsumen' }}</h2>
        <div class="muted">
            Selamat datang, {{ auth()->user()->name }}.
            {{ auth()->user()->isAdmin() ? 'Kelola seluruh operasional wedding organizer.' : 'Lihat paket, vendor rekanan, dan pembayaran pernikahan Anda.' }}
        </div>
    </div>
    <span class="badge rounded-pill text-bg-light p-3">{{ now()->format('d M Y') }}</span>
</div>

<div class="row g-3 mb-4">
    @foreach(auth()->user()->isAdmin()
        ? [['Total Pengantin', $couples], ['Paket Pernikahan', $packages], ['Vendor Rekanan', $vendors], ['Total Booking', $bookings], ['Checklist Selesai', $tasksDone]]
        : [['Booking Saya', $bookings], ['Paket Tersedia', $packages], ['Vendor Rekanan', $vendors]] as $stat)
        <div class="col-md">
            <div class="card p-3 h-100">
                <div class="muted small">{{ $stat[0] }}</div>
                <div class="stat serif">{{ $stat[1] }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <h5 class="serif mb-3">Booking Terbaru</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Pasangan</th>
                            <th>Paket</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latest as $b)
                            <tr>
                                <td>{{ $b->couple->bride_name ?? '-' }} &amp; {{ $b->couple->groom_name ?? '-' }}</td>
                                <td>{{ $b->weddingPackage->name ?? '-' }}</td>
                                <td>
                                    @if(!empty($b->event_date))
                                        {{ \Illuminate\Support\Carbon::parse($b->event_date)->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><span class="badge text-bg-light">{{ $b->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center muted">Belum ada booking.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 h-100 d-flex flex-column">
            <div class="gold small fw-bold">{{ auth()->user()->isAdmin() ? 'FINANCIAL SUMMARY' : 'PEMBAYARAN SAYA' }}</div>
            <h5 class="serif mt-2">Pembayaran Terverifikasi</h5>
            <div class="stat gold">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            <p class="muted small">
                {{ auth()->user()->isAdmin() ? 'Akumulasi pembayaran seluruh konsumen.' : 'Total pembayaran Anda yang sudah diverifikasi.' }}
            </p>
            <a class="btn btn-gold mt-auto" href="{{ auth()->user()->isAdmin() ? route('reports') : route('user.payments') }}">
                {{ auth()->user()->isAdmin() ? 'Lihat Laporan' : 'Lihat Pembayaran' }}
            </a>
        </div>
    </div>
</div>

{{-- 1. Paket Nikah --}}
<div class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="serif mb-0">Paket Nikah</h5>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('manage.index', 'packages') }}" class="btn btn-sm btn-outline-dark">Kelola Paket</a>
        @elseif(\Illuminate\Support\Facades\Route::has('user.packages'))
            <a href="{{ route('user.packages') }}" class="btn btn-sm btn-outline-dark">Lihat Semua Paket</a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Paket</th>
                    <th>Kategori</th>
                    <th>Kapasitas</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($packageList ?? collect() as $pkg)
                    <tr>
                        <td>
                            <strong>{{ $pkg->name }}</strong>
                            @if(!empty($pkg->description))
                                <div class="muted small">{{ $pkg->description }}</div>
                            @endif
                        </td>
                        <td>{{ $pkg->category ?? '-' }}</td>
                        <td>{{ $pkg->capacity ?? '-' }}</td>
                        <td>Rp {{ number_format($pkg->price ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center muted">Belum ada paket nikah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 2. Vendor Rekanan --}}
<div class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="serif mb-0">Vendor Rekanan</h5>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('manage.index', 'vendors') }}" class="btn btn-sm btn-outline-dark">Kelola Vendor</a>
        @elseif(\Illuminate\Support\Facades\Route::has('user.vendors'))
            <a href="{{ route('user.vendors') }}" class="btn btn-sm btn-outline-dark">Lihat Semua Vendor</a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Vendor</th>
                    <th>Kategori</th>
                    <th>Kontak</th>
                    <th>Kisaran Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vendorList ?? collect() as $vendor)
                    <tr>
                        <td>
                            <strong>{{ $vendor->name }}</strong>
                            @if(!empty($vendor->description))
                                <div class="muted small">{{ $vendor->description }}</div>
                            @endif
                        </td>
                        <td>{{ $vendor->category ?? '-' }}</td>
                        <td>{{ $vendor->phone ?? ($vendor->email ?? '-') }}</td>
                        <td>{{ $vendor->price_range ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center muted">Belum ada vendor rekanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 3. Booking Acara --}}
<div class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="serif mb-0">Booking Acara</h5>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('manage.index', 'bookings') }}" class="btn btn-sm btn-outline-dark">Kelola Booking</a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Pasangan</th>
                    <th>Paket</th>
                    <th>Tanggal &amp; Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookingList ?? collect() as $booking)
                    <tr>
                        <td>{{ $booking->couple->bride_name ?? '-' }} &amp; {{ $booking->couple->groom_name ?? '-' }}</td>
                        <td>{{ $booking->weddingPackage->name ?? '-' }}</td>
                        <td>
                            {{ !empty($booking->event_date) ? \Illuminate\Support\Carbon::parse($booking->event_date)->format('d/m/Y') : '-' }}
                            @if(!empty($booking->venue))
                                <div class="muted small">{{ $booking->venue }}</div>
                            @endif
                        </td>
                        <td><span class="badge text-bg-light">{{ $booking->status ?? '-' }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center muted">Belum ada booking acara.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 4. Pembayaran --}}
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="serif mb-0">Pembayaran</h5>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('manage.index', 'payments') }}" class="btn btn-sm btn-outline-dark">Kelola Pembayaran</a>
        @elseif(\Illuminate\Support\Facades\Route::has('user.payments'))
            <a href="{{ route('user.payments') }}" class="btn btn-sm btn-outline-dark">Kelola / Ajukan Pembayaran</a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Booking / Pasangan</th>
                    <th>Metode &amp; Referensi</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paymentList ?? collect() as $payment)
                    <tr>
                        <td>
                            <strong>#{{ $payment->booking_id ?? $payment->id }}</strong>
                            @if(!empty($payment->booking?->couple))
                                <div class="muted small">{{ $payment->booking->couple->bride_name }} &amp; {{ $payment->booking->couple->groom_name }}</div>
                            @endif
                        </td>
                        <td>
                            {{ $payment->method ?? '-' }}
                            @if(!empty($payment->reference))
                                <div class="muted small">Ref: {{ $payment->reference }}</div>
                            @endif
                        </td>
                        <td>Rp {{ number_format($payment->amount ?? 0, 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-light">{{ $payment->status ?? 'Menunggu' }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center muted">Belum ada data pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection