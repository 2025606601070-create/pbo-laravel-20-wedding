<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\WeddingPackage;
use App\Models\Vendor;
use App\Models\Couple;

class DatabaseSeeder extends Seeder
{
 public function run(): void {
  User::updateOrCreate(['email'=>'admin@nurfifwo.test'],['name'=>'NURUL AFIFAH','password'=>Hash::make('password'),'role'=>'Admin']);
  User::updateOrCreate(['email'=>'user@nurfifwo.test'],['name'=>'Wedding User','password'=>Hash::make('password'),'role'=>'User']);
  WeddingPackage::firstOrCreate(['name'=>'Intimate Garden'],['category'=>'Intimate','description'=>'Paket pernikahan intimate bernuansa garden.','price'=>35000000,'capacity'=>100]);
  WeddingPackage::firstOrCreate(['name'=>'Grand Ballroom'],['category'=>'Grand','description'=>'Paket resepsi ballroom elegan.','price'=>95000000,'capacity'=>500]);
  Vendor::firstOrCreate(['name'=>'Bloom Decoration'],['category'=>'Dekorasi','phone'=>'081234567890','price_range'=>'Mulai Rp 5.000.000','description'=>'Vendor dekorasi rekanan.']);
  Couple::firstOrCreate(['bride_name'=>'Alya','groom_name'=>'Raka'],['phone'=>'081234567890','email'=>'alya@example.test']);
 }
}
