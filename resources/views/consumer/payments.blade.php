@extends('layouts.app')
@section('content')
<div class="mb-4">
  <div class="gold small fw-bold">AREA KONSUMEN</div>
  <h2 class="serif">Pembayaran Saya</h2>
  <p class="muted">Anda hanya dapat melihat dan mengajukan pembayaran untuk booking yang terdaftar menggunakan email akun ini.</p>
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
  <div class="col-lg-5">
    <div class="card p-4">
      <h5 class="serif mb-3">Ajukan Pembayaran</h5>
      @if($bookings->isEmpty())
        <div class="alert alert-info mb-0">
          Belum ada booking yang terhubung dengan email akun Anda. Silakan buat pesanan di menu <strong>Paket Pernikahan</strong> atau <strong>Vendor Rekanan</strong> terlebih dahulu.
        </div>
      @else
        <form method="POST" action="{{ route('user.payments.submit') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Booking</label>
            <select class="form-select" name="booking_id" required>
              <option value="">Pilih booking</option>
              @foreach($bookings as $booking)
                @php
                  $eventDateFormatted = $booking->event_date
                    ? \Carbon\Carbon::parse($booking->event_date)->format('d/m/Y')
                    : '-';
                @endphp
                <option value="{{ $booking->id }}" @selected(old('booking_id') == $booking->id)>
                  #{{ $booking->id }} - {{ $booking->weddingPackage->name ?? 'Paket' }} ({{ $eventDateFormatted }})
                </option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah Pembayaran (Rp)</label>
            <input class="form-control" type="number" name="amount" min="1" step="1" value="{{ old('amount') }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Tanggal Pembayaran</label>
            <input class="form-control" type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Metode Pembayaran</label>
            <select class="form-select" name="method" required>
              <option value="">Pilih metode</option>
              <option value="Transfer Bank" @selected(old('method') === 'Transfer Bank')>Transfer Bank</option>
              <option value="Virtual Account" @selected(old('method') === 'Virtual Account')>Virtual Account</option>
              <option value="QRIS" @selected(old('method') === 'QRIS')>QRIS</option>
              <option value="Tunai" @selected(old('method') === 'Tunai')>Tunai</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor Referensi (opsional)</label>
            <input class="form-control" name="reference" maxlength="150" value="{{ old('reference') }}">
          </div>
          <button type="submit" class="btn btn-gold w-100">Kirim Pengajuan</button>
        </form>
      @endif
    </div>
  </div>

  <div class="col-12">
    <div class="card p-4">
      <h5 class="serif mb-3">Status Pesanan & Pembatalan</h5>
      <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Booking</th><th>Tanggal Acara</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
      @forelse($bookings as $booking)
        <tr><td>#{{ $booking->id }} - {{ $booking->weddingPackage->name ?? 'Paket' }}</td><td>{{ optional($booking->event_date)->format('d/m/Y') }}</td><td>Rp {{ number_format($booking->total_price,0,',','.') }}</td><td><span class="badge text-bg-{{ $booking->status==='Lunas'?'success':($booking->status==='Dibatalkan'?'danger':'warning') }}">{{ $booking->status }}</span></td><td>
        @if(!in_array($booking->status,['Lunas','Dibatalkan']))
          <form method="POST" action="{{ route('user.bookings.cancel',$booking) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">@csrf<button class="btn btn-sm btn-outline-danger">Batalkan</button></form>
        @else <span class="muted small">—</span> @endif
        </td></tr>
      @empty<tr><td colspan="5" class="text-center muted">Belum ada pesanan.</td></tr>@endforelse
      </tbody></table></div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card p-4">
      <h5 class="serif mb-3">Riwayat Pembayaran</h5>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Booking</th>
              <th>Tanggal</th>
              <th>Jumlah</th>
              <th>Metode</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($payments as $payment)
              @php
                $payDateFormatted = $payment->payment_date
                  ? \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y')
                  : '-';
              @endphp
              <tr>
                <td>#{{ $payment->booking_id }}</td>
                <td>{{ $payDateFormatted }}</td>
                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                <td>{{ $payment->method }}</td>
                <td>
                  <span class="badge {{ $payment->status==='Terverifikasi'?'text-bg-success':($payment->status==='Ditolak'?'text-bg-danger':'text-bg-warning') }}">
                    {{ $payment->status }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center muted">Belum ada riwayat pembayaran.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{ $payments->links() }}
    </div>
  </div>
</div>
@if($celebratePayment ?? false)
<div id="flower-celebration" aria-hidden="true"></div>
<style>
#flower-celebration{position:fixed;inset:0;pointer-events:none;overflow:hidden;z-index:9999}
.flower-petal{position:absolute;top:-40px;font-size:22px;animation:flower-fall linear forwards;filter:drop-shadow(0 2px 2px #0002)}
@keyframes flower-fall{to{transform:translate3d(var(--drift),110vh,0) rotate(720deg);opacity:.2}}
</style>
<script>
(()=>{const layer=document.getElementById('flower-celebration');const petals=['🌸','🌺','🌼','🌷','💮'];for(let i=0;i<65;i++){const el=document.createElement('span');el.className='flower-petal';el.textContent=petals[Math.floor(Math.random()*petals.length)];el.style.left=Math.random()*100+'%';el.style.setProperty('--drift',(Math.random()*220-110)+'px');el.style.animationDuration=(3+Math.random()*4)+'s';el.style.animationDelay=(Math.random()*2)+'s';layer.appendChild(el)}setTimeout(()=>layer.remove(),9000)})();
</script>
@endif
@endsection