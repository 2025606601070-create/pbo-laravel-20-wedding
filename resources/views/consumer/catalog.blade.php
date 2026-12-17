@extends('layouts.app')
@section('content')
<div class="mb-4 d-flex justify-content-between align-items-end flex-wrap gap-2">
  <div>
    <div class="gold small fw-bold">INFORMASI LAYANAN</div>
    <h2 class="serif mb-1">{{ $title }}</h2>
    <p class="muted mb-0">Pilih paket atau vendor referensi, lalu ajukan pemesanan dan pembayaran langsung ke admin.</p>
  </div>
  <a href="{{ route('user.payments') }}" class="btn btn-outline-secondary btn-sm">Lihat Pesanan & Pembayaran Saya</a>
</div>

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

<div class="row g-3">
@forelse($items as $item)
  @php
    $imgSrc = null;
    if (!empty($item->image)) {
        $imgSrc = str_starts_with($item->image, 'http')
            ? $item->image
            : asset(ltrim($item->image, '/'));
    }
    $isPackage = ($type ?? '') === 'packages';
    $pkgId = $isPackage ? $item->id : ($defaultPackageId ?? '');
    $vendorId = !$isPackage ? $item->id : '';
    $estPrice = $isPackage ? (float) ($item->price ?? 0) : 0;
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

        @if($isPackage)
          <p class="muted small flex-grow-1">{{ $item->description ?: 'Paket pernikahan dari NURFIF.W.O.' }}</p>
          <div class="fw-bold gold fs-5">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
          <small class="muted mb-3">Kapasitas {{ number_format($item->capacity) }} orang</small>
        @else
          <p class="muted small flex-grow-1">{{ $item->description ?: 'Vendor rekanan NURFIF.W.O.' }}</p>
          <div class="fw-semibold">{{ $item->price_range ?: 'Hubungi admin untuk informasi harga' }}</div>
          <small class="muted mb-3">{{ $item->phone }}</small>
        @endif

        <button
          type="button"
          class="btn btn-dark w-100 mt-auto pilih-item-btn"
          data-name="{{ $item->name }}"
          data-package-id="{{ $pkgId }}"
          data-vendor-id="{{ $vendorId }}"
          data-price="{{ $estPrice }}"
        >
          Pesan {{ $isPackage ? 'Paket' : 'Vendor' }} Ini
        </button>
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

{{-- Form Pemesanan & Pembayaran Langsung --}}
<div class="card p-4 mt-5" id="form-pemesanan-card">
  <div class="gold small fw-bold">FORM PEMESANAN & PEMBAYARAN</div>
  <h4 class="serif mb-1">Ajukan Pesanan: <span id="selected-item-label">{{ old('selected_label', 'Pilih Paket atau Vendor di atas') }}</span></h4>
  <p class="muted small mb-4">Data pesanan otomatis masuk ke daftar Booking & Pembayaran Admin.</p>

  <form action="{{ route('user.bookings.submit') }}" method="POST">
    @csrf
    <input type="hidden" name="selected_label" id="selected_label" value="{{ old('selected_label') }}">
    <input type="hidden" name="wedding_package_id" id="wedding_package_id" value="{{ old('wedding_package_id', $defaultPackageId ?? '') }}">
    <input type="hidden" name="vendor_id" id="vendor_id" value="{{ old('vendor_id') }}">

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama Pengantin Wanita</label>
        <input type="text" name="bride_name" class="form-control" value="{{ old('bride_name') }}" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Nama Pengantin Pria</label>
        <input type="text" name="groom_name" class="form-control" value="{{ old('groom_name') }}" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Nomor Telepon / WhatsApp</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
      </div>
      <div class="col-md-4">
        <label class="form-label">Tanggal Acara</label>
        <input type="date" name="event_date" class="form-control" value="{{ old('event_date') }}" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Perkiraan Jumlah Tamu</label>
        <input type="number" name="guest_count" min="1" class="form-control" value="{{ old('guest_count', 100) }}" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Lokasi / Venue Acara</label>
        <input type="text" name="venue" class="form-control" value="{{ old('venue') }}" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Total Harga / Estimasi (Rp)</label>
        <input type="number" step="0.01" min="0" name="total_price" id="total_price" class="form-control" value="{{ old('total_price', 0) }}" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Pilihan Pembayaran</label>
        <select name="payment_plan" id="payment_plan" class="form-select" required>
          <option value="dp" @selected(old('payment_plan', 'dp') === 'dp')>Bayar DP (minimal 30%)</option>
          <option value="lunas" @selected(old('payment_plan') === 'lunas')>Bayar Lunas</option>
        </select>
      </div>

      <div class="col-12">
        <label class="form-label">Catatan Tambahan</label>
        <textarea name="notes" rows="2" class="form-control" placeholder="Request khusus, jam akad/resepsi, dll.">{{ old('notes') }}</textarea>
      </div>

      <div class="col-12"><hr class="my-1"></div>
      <div class="col-12"><div class="small fw-bold gold">PEMBAYARAN AWAL — WAJIB DIPILIH</div><small class="muted">DP minimal 30% dari total harga. Jika memilih lunas, pembayaran minimal sebesar total harga. Kelebihan pembayaran akan tercatat sebagai pembayaran lebih.</small></div>

      <div class="col-md-4">
        <label class="form-label">Nominal Pembayaran (Rp)</label>
        <input type="number" step="0.01" min="1" name="pay_now_amount" id="pay_now_amount" class="form-control" value="{{ old('pay_now_amount') }}" placeholder="Masukkan nominal sesuai pilihan" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Metode Pembayaran</label>
        <select name="payment_method" class="form-select">
          <option value="Transfer Bank" @selected(old('payment_method') === 'Transfer Bank')>Transfer Bank</option>
          <option value="E-Wallet" @selected(old('payment_method') === 'E-Wallet')>E-Wallet</option>
          <option value="Tunai" @selected(old('payment_method') === 'Tunai')>Tunai</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">No. Referensi / Bukti Transfer</label>
        <input type="text" name="payment_reference" class="form-control" value="{{ old('payment_reference') }}" placeholder="Contoh: TRX-12345">
      </div>
    </div>

    <div class="mt-4 d-flex gap-2">
      <button type="submit" class="btn btn-primary">Kirim Pesanan & Pembayaran</button>
    </div>
  </form>
</div>

<script>
document.querySelectorAll('.pilih-item-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const name = btn.dataset.name;
    const pkgId = btn.dataset.packageId;
    const vendorId = btn.dataset.vendorId;
    const price = btn.dataset.price;

    document.getElementById('selected-item-label').textContent = name;
    document.getElementById('selected_label').value = name;
    if (pkgId) document.getElementById('wedding_package_id').value = pkgId;
    document.getElementById('vendor_id').value = vendorId || '';
    if (price && parseFloat(price) > 0) {
      document.getElementById('total_price').value = price;
    }

    document.getElementById('form-pemesanan-card').scrollIntoView({ behavior: 'smooth' });
    updatePaymentHint();
  });
});
const planSelect = document.getElementById('payment_plan');
const amountInput = document.getElementById('pay_now_amount');
function updatePaymentHint() {
  const total = Number(document.getElementById('total_price').value || 0);
  const minDp = Math.ceil(total * 0.30);
  amountInput.min = planSelect.value === 'dp' ? minDp : total;
  amountInput.placeholder = planSelect.value === 'dp' ? `Minimal DP Rp ${minDp.toLocaleString('id-ID')}` : `Minimal lunas Rp ${total.toLocaleString('id-ID')}`;
}
planSelect.addEventListener('change', updatePaymentHint);
document.getElementById('total_price').addEventListener('input', updatePaymentHint);
updatePaymentHint();
</script>
@endsection