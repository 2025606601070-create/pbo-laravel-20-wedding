<?php
namespace App\Http\Controllers;

use App\Models\{Couple,WeddingPackage,Vendor,Booking,EventTask,Payment};
use App\Services\WeddingManagementService;
use App\Exceptions\InvalidWeddingBookingException;
use Illuminate\Http\Request;

class OrganizerController extends Controller
{
 private array $map = [
  'couples'=>[Couple::class,'Calon Pengantin',['bride_name'=>'Nama Pengantin Wanita','groom_name'=>'Nama Pengantin Pria','phone'=>'Nomor Telepon','email'=>'Email']],
  'packages'=>[WeddingPackage::class,'Paket Pernikahan',['name'=>'Nama Paket','category'=>'Kategori','description'=>'Deskripsi','price'=>'Harga','capacity'=>'Kapasitas','image'=>'Foto Referensi']],
  'vendors'=>[Vendor::class,'Vendor Rekanan',['name'=>'Nama Vendor','category'=>'Kategori','phone'=>'Telepon','email'=>'Email','price_range'=>'Kisaran Harga','description'=>'Deskripsi','image'=>'Foto Referensi']],
  'bookings'=>[Booking::class,'Booking Pernikahan',['couple_id'=>'ID Calon Pengantin','wedding_package_id'=>'ID Paket','event_date'=>'Tanggal Acara','venue'=>'Lokasi','guest_count'=>'Jumlah Tamu','total_price'=>'Total Harga','deposit'=>'DP','status'=>'Status','notes'=>'Catatan']],
  'tasks'=>[EventTask::class,'Checklist Acara',['booking_id'=>'ID Booking','title'=>'Nama Tugas','due_date'=>'Batas Waktu','is_completed'=>'Selesai (1/0)','notes'=>'Catatan']],
  'payments'=>[Payment::class,'Pembayaran',['booking_id'=>'ID Booking','amount'=>'Jumlah','payment_date'=>'Tanggal Bayar','method'=>'Metode','status'=>'Status','reference'=>'Referensi']],
 ];

 public function dashboard()
 {
     $user = auth()->user();
     $isAdmin = $user->isAdmin();

     $bookingQuery = Booking::with(['couple', 'weddingPackage'])
         ->when(!$isAdmin, fn ($q) => $q->whereHas('couple', fn ($c) => $c->where('email', $user->email)));

     $paymentQuery = Payment::with(['booking.couple', 'booking.weddingPackage'])
         ->when(!$isAdmin, fn ($q) => $q->whereHas('booking.couple', fn ($c) => $c->where('email', $user->email)));

     return view('dashboard', [
         'couples'     => $isAdmin ? Couple::count() : Couple::where('email', $user->email)->count(),
         'packages'    => WeddingPackage::count(),
         'vendors'     => Vendor::count(),
         'bookings'    => (clone $bookingQuery)->count(),
         'tasksDone'   => $isAdmin ? EventTask::where('is_completed', true)->count() : 0,
         'revenue'     => (clone $paymentQuery)->where('status', 'Terverifikasi')->sum('amount'),
         'latest'      => (clone $bookingQuery)->latest()->take(5)->get(),
         'packageList' => WeddingPackage::orderBy('price')->take(6)->get(),
         'vendorList'  => Vendor::orderBy('name')->take(6)->get(),
         'bookingList' => (clone $bookingQuery)->latest()->take(6)->get(),
         'paymentList' => (clone $paymentQuery)->latest()->take(6)->get(),
     ]);
 }

 public function index(Request $request, string $entity)
 {
  abort_unless(isset($this->map[$entity]), 404);
  [$class, $title, $fields] = $this->map[$entity];
  $query = $class::query();
  if ($entity === 'payments') $query->with('booking.couple', 'booking.weddingPackage');
  if ($entity === 'bookings') $query->with('couple', 'weddingPackage');
  if ($request->filled('q')) {
   $query->where(function ($q) use ($fields, $request) {
    foreach (array_keys($fields) as $field) {
     if (in_array($field, ['description', 'notes', 'image'])) continue;
     $q->orWhere($field, 'like', '%' . $request->q . '%');
    }
   });
  }
  $items = $query->latest()->paginate(10)->withQueryString();
  return view('organizer.index', compact('entity', 'title', 'fields', 'items'));
 }

 public function store(Request $request, string $entity)
 {
  abort_unless(isset($this->map[$entity]), 404);
  [$class, $title, $fields] = $this->map[$entity];
  $rules = [];
  foreach (array_keys($fields) as $field) {
   $rules[$field] = match ($field) {
    'email' => 'nullable|email',
    'phone' => 'nullable|string|max:30',
    'price', 'total_price', 'deposit', 'amount' => 'required|numeric|min:0',
    'couple_id', 'wedding_package_id', 'booking_id' => 'required|integer',
    'event_date', 'payment_date', 'due_date' => 'nullable|date',
    'guest_count', 'capacity' => 'nullable|integer|min:0',
    'is_completed' => 'nullable|boolean',
    'bride_name', 'groom_name', 'name', 'category', 'title', 'venue', 'method' => 'required|string|max:255',
    default => 'nullable|string'
   };
  }
  $data = $request->validate($rules);
  try {
   if ($entity === 'bookings') app(WeddingManagementService::class)->createBooking($data);
   else $class::create($data);
   return back()->with('success', $title . ' berhasil ditambahkan.');
  } catch (InvalidWeddingBookingException $e) {
   return back()->withErrors(['deposit' => $e->getMessage()])->withInput();
  }
 }

 public function edit(string $entity, int $id)
 {
  abort_unless(isset($this->map[$entity]), 404);
  [$class, $title, $fields] = $this->map[$entity];
  $item = $class::findOrFail($id);
  return view('organizer.edit', compact('entity', 'title', 'fields', 'item'));
 }

 public function update(Request $request, string $entity, int $id)
 {
  abort_unless(isset($this->map[$entity]), 404);
  [$class, $title, $fields] = $this->map[$entity];
  $rules = [];
  foreach (array_keys($fields) as $field) {
   $rules[$field] = in_array($field, ['price', 'total_price', 'deposit', 'amount']) ? 'required|numeric|min:0' :
    ($field === 'couple_id' ? 'required|exists:couples,id' :
    ($field === 'wedding_package_id' ? 'required|exists:wedding_packages,id' :
    ($field === 'booking_id' ? 'required|exists:bookings,id' :
    (in_array($field, ['event_date', 'payment_date', 'due_date']) ? 'nullable|date' : 'nullable'))));
  }
  $data = $request->validate($rules);
  $class::findOrFail($id)->update($data);
  return redirect()->route('manage.index', $entity)->with('success', $title . ' berhasil diperbarui.');
 }

 public function destroy(string $entity, int $id)
 {
  abort_unless(isset($this->map[$entity]), 404);
  [$class] = $this->map[$entity];
  $class::findOrFail($id)->delete();
  return back()->with('success', 'Data berhasil dihapus.');
 }

 public function userPackages()
 {
  $items = WeddingPackage::orderBy('price')->paginate(12);
  $defaultPackage = WeddingPackage::orderBy('price')->first();
  return view('consumer.catalog', [
   'title' => 'Paket Pernikahan',
   'items' => $items,
   'type' => 'packages',
   'defaultPackageId' => $defaultPackage?->id,
  ]);
 }

 public function userVendors()
 {
  $items = Vendor::orderBy('name')->paginate(12);
  $defaultPackage = WeddingPackage::orderBy('price')->first();
  return view('consumer.catalog', [
   'title' => 'Vendor Rekanan',
   'items' => $items,
   'type' => 'vendors',
   'defaultPackageId' => $defaultPackage?->id,
  ]);
 }

 public function submitBooking(Request $request)
 {
  $validated = $request->validate([
   'wedding_package_id' => 'nullable|integer|exists:wedding_packages,id',
   'vendor_id'          => 'nullable|integer|exists:vendors,id',
   'bride_name'         => 'required|string|max:120',
   'groom_name'         => 'required|string|max:120',
   'phone'              => 'nullable|string|max:30',
   'event_date'         => 'required|date',
   'venue'              => 'required|string|max:255',
   'guest_count'        => 'required|integer|min:1',
   'total_price'        => 'required|numeric|min:0',
   'deposit'            => 'nullable|numeric|min:0',
   'payment_plan'       => 'required|in:dp,lunas',
   'notes'              => 'nullable|string|max:1000',
   // Opsional: jika user langsung bayar saat membuat pesanan
   'pay_now_amount'     => 'required|numeric|min:1',
   'payment_method'     => 'nullable|string|max:80',
   'payment_reference'  => 'nullable|string|max:150',
  ]);

  $user = auth()->user();

  $couple = Couple::firstOrCreate(
   ['email' => $user->email],
   [
    'bride_name' => $validated['bride_name'],
    'groom_name' => $validated['groom_name'],
    'phone'      => $validated['phone'] ?? '-',
   ]
  );

  $couple->update([
   'bride_name' => $validated['bride_name'],
   'groom_name' => $validated['groom_name'],
   'phone'      => $validated['phone'] ?? $couple->phone,
  ]);

  $packageId = $validated['wedding_package_id'] ?? WeddingPackage::orderBy('price')->value('id');
  $vendor = !empty($validated['vendor_id']) ? Vendor::find($validated['vendor_id']) : null;

  $noteParts = [];
  if ($vendor) {
   $noteParts[] = 'Vendor dipilih: ' . $vendor->name . ($vendor->price_range ? ' (' . $vendor->price_range . ')' : '');
  }
  if (!empty($validated['notes'])) {
   $noteParts[] = $validated['notes'];
  }

  $packagePrice = (float) WeddingPackage::findOrFail($packageId)->price;
  $minimumDp = round(max($packagePrice, (float) $validated['total_price']) * 0.30, 2);
  $payAmount = (float) $validated['pay_now_amount'];
  if ($validated['payment_plan'] === 'dp' && ($payAmount < $minimumDp || $payAmount >= (float) $validated['total_price'])) {
   return back()->withErrors(['pay_now_amount' => 'Pembayaran DP harus minimal 30% (Rp ' . number_format($minimumDp, 0, ',', '.') . ') dan kurang dari total harga.'])->withInput();
  }
  if ($validated['payment_plan'] === 'lunas' && $payAmount < (float) $validated['total_price']) {
   return back()->withErrors(['pay_now_amount' => 'Untuk pilihan bayar lunas, nominal harus sama dengan atau melebihi total harga.'])->withInput();
  }

  $bookingPayload = [
   'couple_id'          => $couple->id,
   'wedding_package_id' => $packageId,
   'event_date'         => $validated['event_date'],
   'venue'              => $validated['venue'],
   'guest_count'        => $validated['guest_count'],
   'total_price'        => $validated['total_price'],
   'deposit'            => $validated['payment_plan'] === 'lunas' ? $validated['total_price'] : $minimumDp,
   'status'             => 'Menunggu',
   'notes'              => implode(' | ', $noteParts) ?: null,
  ];

  try {
   $booking = app(WeddingManagementService::class)->createBooking($bookingPayload);

   if (!empty($validated['pay_now_amount'])) {
    Payment::create([
     'booking_id'   => $booking->id,
     'amount'       => $validated['pay_now_amount'],
     'payment_date' => now()->toDateString(),
     'method'       => $validated['payment_method'] ?? 'Transfer Bank',
     'status'       => 'Menunggu',
     'reference'    => $validated['payment_reference'] ?? 'Bayar saat pemesanan',
    ]);
   }

   return redirect()->route('user.payments')
    ->with('success', 'Pesanan berhasil dibuat dan diteruskan ke admin. Silakan lanjutkan atau pantau pembayaran Anda di sini.');
  } catch (InvalidWeddingBookingException $e) {
   return back()->withErrors(['deposit' => $e->getMessage()])->withInput();
  }
 }

 public function userPayments()
 {
  $email = auth()->user()->email;
  $payments = Payment::with('booking.couple', 'booking.weddingPackage')
   ->whereHas('booking.couple', fn ($q) => $q->where('email', $email))
   ->latest()
   ->paginate(10);

  $bookings = Booking::with(['weddingPackage', 'payments'])
   ->whereHas('couple', fn ($q) => $q->where('email', $email))
   ->latest()
   ->get();

  $celebratePayment = false;
  foreach ($bookings as $booking) {
   $key = 'celebrated_booking_' . $booking->id;
   if ($booking->status === 'Lunas' && !session()->get($key, false)) {
    $celebratePayment = true;
    session()->put($key, true);
    break;
   }
  }
  return view('consumer.payments', compact('payments', 'bookings', 'celebratePayment'));
 }

 public function cancelBooking(Booking $booking)
 {
  $owned = $booking->couple()->where('email', auth()->user()->email)->exists();
  abort_unless($owned, 403, 'Pesanan ini bukan milik akun Anda.');
  if (in_array($booking->status, ['Lunas', 'Dibatalkan'])) {
   return back()->withErrors(['booking' => 'Pesanan lunas atau sudah dibatalkan tidak dapat dibatalkan melalui menu ini.']);
  }
  $booking->update(['status' => 'Dibatalkan']);
  $booking->payments()->where('status', 'Menunggu')->update(['status' => 'Ditolak']);
  return back()->with('success', 'Pesanan berhasil dibatalkan. Silakan hubungi admin terkait pembayaran yang sudah diverifikasi.');
 }

 public function submitPayment(Request $request)
 {
  $data = $request->validate([
   'booking_id'   => 'required|integer|exists:bookings,id',
   'amount'       => 'required|numeric|min:1',
   'payment_date' => 'required|date',
   'method'       => 'required|string|max:80',
   'reference'    => 'nullable|string|max:150',
  ]);

  $booking = Booking::with('weddingPackage')->where('id', $data['booking_id'])
   ->whereHas('couple', fn ($q) => $q->where('email', auth()->user()->email))
   ->first();
  abort_unless($booking, 403, 'Pembayaran hanya dapat diajukan untuk booking milik akun Anda.');
  if (in_array($booking->status, ['Dibatalkan', 'Lunas'])) {
   return back()->withErrors(['booking_id' => 'Pesanan dibatalkan atau sudah lunas, pembayaran tidak dapat ditambahkan.'])->withInput();
  }
  $alreadySubmitted = (float) Payment::where('booking_id', $booking->id)
   ->whereIn('status', ['Menunggu', 'Terverifikasi'])->sum('amount');
  $minimumDp = round(max((float) ($booking->weddingPackage->price ?? 0), (float) $booking->total_price) * 0.30, 2);
  if ($alreadySubmitted + (float) $data['amount'] < $minimumDp) {
   return back()->withErrors(['amount' => 'Total pembayaran minimal DP 30% yaitu Rp ' . number_format($minimumDp, 0, ',', '.') . '.'])->withInput();
  }

  $data['status'] = 'Menunggu';
  Payment::create($data);

  return back()->with('success', 'Pembayaran berhasil dikirim dan sedang menunggu verifikasi admin.');
 }

 public function verifyPayment(Payment $payment)
 {
  $payment->update(['status' => 'Terverifikasi']);
  $becamePaid = false;
  if ($payment->booking) {
   $booking = $payment->booking;
   $totalPaid = Payment::where('booking_id', $payment->booking_id)->where('status', 'Terverifikasi')->sum('amount');
   if ($booking->total_price > 0 && $totalPaid >= $booking->total_price) {
    $becamePaid = $booking->status !== 'Lunas';
    $booking->update(['status' => 'Lunas']);
   } elseif (!in_array($booking->status, ['Dibatalkan', 'Lunas'])) {
    $booking->update(['status' => 'Terkonfirmasi']);
   }
  }
  $response = back()->with('success', 'Pembayaran berhasil diverifikasi.');
  return $becamePaid ? $response->with('payment_completed', true) : $response;
 }

 public function rejectPayment(Payment $payment)
 {
  $payment->update(['status' => 'Ditolak']);
  return back()->with('success', 'Pembayaran ditandai Ditolak.');
 }

 public function reports()
 {
  $payments = Payment::with('booking.couple', 'booking.weddingPackage')->latest()->paginate(15);
  $total = Payment::where('status', 'Terverifikasi')->sum('amount');
  return view('organizer.reports', compact('payments', 'total'));
 }

 public function completeTask(EventTask $task)
 {
  $task->update(['is_completed' => true]);
  return back()->with('success', 'Checklist ditandai selesai.');
 }
}