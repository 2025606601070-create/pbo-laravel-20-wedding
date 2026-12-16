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
  'packages'=>[WeddingPackage::class,'Paket Pernikahan',['name'=>'Nama Paket','category'=>'Kategori','description'=>'Deskripsi','price'=>'Harga','capacity'=>'Kapasitas']],
  'vendors'=>[Vendor::class,'Vendor Rekanan',['name'=>'Nama Vendor','category'=>'Kategori','phone'=>'Telepon','email'=>'Email','price_range'=>'Kisaran Harga','description'=>'Deskripsi']],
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
        'couples'        => $isAdmin ? Couple::count() : Couple::where('email', $user->email)->count(),
        'packages'       => WeddingPackage::count(),
        'vendors'        => Vendor::count(),
        'bookings'       => (clone $bookingQuery)->count(),
        'tasksDone'      => $isAdmin ? EventTask::where('is_completed', true)->count() : 0,
        'revenue'        => (clone $paymentQuery)->where('status', 'Terverifikasi')->sum('amount'),
        'latest'         => (clone $bookingQuery)->latest()->take(5)->get(),

        // Tambahan koleksi untuk 4 bagian dashboard
        'packageList'    => WeddingPackage::orderBy('price')->take(6)->get(),
        'vendorList'     => Vendor::orderBy('name')->take(6)->get(),
        'bookingList'    => (clone $bookingQuery)->latest()->take(6)->get(),
        'paymentList'    => (clone $paymentQuery)->latest()->take(6)->get(),
    ]);
}

 public function index(Request $request,string $entity){
  abort_unless(isset($this->map[$entity]),404);
  [$class,$title,$fields]=$this->map[$entity];
  $query=$class::query();
  if($request->filled('q')) $query->where(function($q) use($fields,$request){foreach(array_keys($fields) as $field){if(in_array($field,['description','notes'])) continue; $q->orWhere($field,'like','%'.$request->q.'%');}});
  $items=$query->latest()->paginate(10)->withQueryString();
  return view('organizer.index',compact('entity','title','fields','items'));
 }
 public function store(Request $request,string $entity){
  abort_unless(isset($this->map[$entity]),404);
  [$class,$title,$fields]=$this->map[$entity];
  $rules=[];
  foreach(array_keys($fields) as $field) $rules[$field]=match($field){
   'email'=>'nullable|email','phone'=>'nullable|string|max:30','price','total_price','deposit','amount'=>'required|numeric|min:0',
   'couple_id','wedding_package_id','booking_id'=>'required|integer','event_date','payment_date','due_date'=>'nullable|date',
   'guest_count','capacity'=>'nullable|integer|min:0','is_completed'=>'nullable|boolean',
   'bride_name','groom_name','name','category','title','venue','method'=>'required|string|max:255',
   default=>'nullable|string'
  };
  $data=$request->validate($rules);
  try {
   if($entity==='bookings') app(WeddingManagementService::class)->createBooking($data);
   else $class::create($data);
   return back()->with('success',$title.' berhasil ditambahkan.');
  } catch(InvalidWeddingBookingException $e){return back()->withErrors(['deposit'=>$e->getMessage()])->withInput();}
 }
 public function edit(string $entity,int $id){
  abort_unless(isset($this->map[$entity]),404);
  [$class,$title,$fields]=$this->map[$entity];
  $item=$class::findOrFail($id);
  return view('organizer.edit',compact('entity','title','fields','item'));
 }
 public function update(Request $request,string $entity,int $id){
  abort_unless(isset($this->map[$entity]),404);
  [$class,$title,$fields]=$this->map[$entity];
  $rules=[];
  foreach(array_keys($fields) as $field) {
   $rules[$field]=in_array($field,['price','total_price','deposit','amount'])?'required|numeric|min:0':
    ($field==='couple_id'?'required|exists:couples,id':
    ($field==='wedding_package_id'?'required|exists:wedding_packages,id':
    ($field==='booking_id'?'required|exists:bookings,id':
    (in_array($field,['event_date','payment_date','due_date'])?'nullable|date':'nullable'))));
  }
  $data=$request->validate($rules);
  $class::findOrFail($id)->update($data);
  return redirect()->route('manage.index',$entity)->with('success',$title.' berhasil diperbarui.');
 }
 public function destroy(string $entity,int $id){
  abort_unless(isset($this->map[$entity]),404);
  [$class]=$this->map[$entity]; $class::findOrFail($id)->delete();
  return back()->with('success','Data berhasil dihapus.');
 }
 public function userPackages(){
  $items=WeddingPackage::orderBy('price')->paginate(12);
  return view('consumer.catalog', ['title'=>'Paket Pernikahan','items'=>$items,'type'=>'packages']);
 }
 public function userVendors(){
  $items=Vendor::orderBy('name')->paginate(12);
  return view('consumer.catalog', ['title'=>'Vendor Rekanan','items'=>$items,'type'=>'vendors']);
 }
 public function userPayments(){
  $email=auth()->user()->email;
  $payments=Payment::with('booking.couple','booking.weddingPackage')
   ->whereHas('booking.couple',fn($q)=>$q->where('email',$email))->latest()->paginate(10);
  $bookings=Booking::with('weddingPackage')->whereHas('couple',fn($q)=>$q->where('email',$email))->latest()->get();
  return view('consumer.payments',compact('payments','bookings'));
 }
 public function submitPayment(Request $request){
  $data=$request->validate([
   'booking_id'=>'required|integer|exists:bookings,id',
   'amount'=>'required|numeric|min:1',
   'payment_date'=>'required|date',
   'method'=>'required|string|max:80',
   'reference'=>'nullable|string|max:150'
  ]);
  $owned=Booking::where('id',$data['booking_id'])->whereHas('couple',fn($q)=>$q->where('email',auth()->user()->email))->exists();
  abort_unless($owned,403,'Pembayaran hanya dapat diajukan untuk booking milik akun Anda.');
  $data['status']='Menunggu';
  Payment::create($data);
  return back()->with('success','Pengajuan pembayaran berhasil dikirim dan menunggu verifikasi admin.');
 }
 public function reports(){
  $payments=Payment::with('booking.couple')->latest()->paginate(15);
  $total=Payment::where('status','Terverifikasi')->sum('amount');
  return view('organizer.reports',compact('payments','total'));
 }
 public function completeTask(EventTask $task){
  $task->update(['is_completed'=>true]); return back()->with('success','Checklist ditandai selesai.');
 }
}
