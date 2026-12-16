@extends('layouts.app')
@section('content')
<div class="mb-4">
  <div class="gold small fw-bold">INFORMASI LAYANAN</div>
  <h2 class="serif">{{ $title }}</h2>
  <p class="muted">Informasi berikut dapat dilihat oleh konsumen. Pengelolaan data dilakukan oleh admin.</p>
</div>

<div class="row g-3">
  @forelse($items as $item)
    @php
      $imgSrc = null;
      if (!empty($item->image)) {
          $imgSrc = str_starts_with($item->image, 'http')
              ? $item->image
              : asset(ltrim($item->image, '/'));
      }
    @endphp
    <div class="col-md-6 col-xl-4">
      <div class="card h-100 overflow-hidden d-flex flex-column">
        @if($imgSrc)
          <img
            src="{{ $imgSrc }}"
            alt="{{ $item->name }}"
            class="w-100"
            style="height: 200px; object-fit: cover;"
          >
        @endif

        <div class="p-4 d-flex flex-column flex-grow-1">
          <div class="gold small fw-bold">{{ $item->category }}</div>
          <h5 class="serif mt-2">{{ $item->name }}</h5>

          @if($type==='packages')
            <p class="muted small flex-grow-1">{{ $item->description ?: 'Paket pernikahan dari NURFIF.W.O.' }}</p>
            <div class="fw-bold gold fs-5">Rp {{ number_format($item->price,0,',','.') }}</div>
            <small class="muted">Kapasitas {{ number_format($item->capacity) }} orang</small>
          @else
            <p class="muted small flex-grow-1">{{ $item->description ?: 'Vendor rekanan NURFIF.W.O.' }}</p>
            <div class="fw-semibold">{{ $item->price_range ?: 'Hubungi admin untuk informasi harga' }}</div>
            <small class="muted">{{ $item->phone }}</small>
          @endif
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card p-4 text-center muted">Belum ada data {{ strtolower($title) }}.</div>
    </div>
  @endforelse
</div>

<div class="mt-4">{{ $items->links() }}</div>
@endsection