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
 public function dashboard(){
  return view('dashboard',[
   'couples'=>Couple::count(),'packages'=>WeddingPackage::count(),'vendors'=>Vendor::count(),
   'bookings'=>Booking::count(),'tasksDone'=>EventTask::where('is_completed',true)->count(),
   'revenue'=>Payment::where('status','Terverifikasi')->sum('amount'),
   'latest'=>Booking::with(['couple','weddingPackage'])->latest()->take(5)->get()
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
    (in_array($field,['couple_id','wedding_package_id','booking_id'])?'required|integer':
    (in_array($field,['event_date','payment_date','due_date'])?'nullable|date':'nullable'));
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
 public function reports(){
  $payments=Payment::with('booking.couple')->latest()->paginate(15);
  $total=Payment::where('status','Terverifikasi')->sum('amount');
  return view('organizer.reports',compact('payments','total'));
 }
 public function completeTask(EventTask $task){
  $task->update(['is_completed'=>true]); return back()->with('success','Checklist ditandai selesai.');
 }
}
