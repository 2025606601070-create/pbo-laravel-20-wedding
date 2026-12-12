<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void {
  Schema::create('couples', function(Blueprint $t){$t->id();$t->string('bride_name');$t->string('groom_name');$t->string('phone',30);$t->string('email')->nullable();$t->timestamps();});
  Schema::create('wedding_packages', function(Blueprint $t){$t->id();$t->string('name');$t->string('category');$t->text('description')->nullable();$t->decimal('price',14,2);$t->unsignedInteger('capacity')->default(100);$t->timestamps();});
  Schema::create('vendors', function(Blueprint $t){$t->id();$t->string('name');$t->string('category');$t->string('phone',30)->nullable();$t->string('email')->nullable();$t->string('price_range')->nullable();$t->text('description')->nullable();$t->timestamps();});
  Schema::create('bookings', function(Blueprint $t){$t->id();$t->foreignId('couple_id')->constrained()->cascadeOnDelete();$t->foreignId('wedding_package_id')->constrained()->restrictOnDelete();$t->date('event_date');$t->string('venue');$t->unsignedInteger('guest_count')->default(0);$t->decimal('total_price',14,2);$t->decimal('deposit',14,2)->default(0);$t->string('status')->default('Menunggu');$t->text('notes')->nullable();$t->timestamps();});
  Schema::create('booking_vendor', function(Blueprint $t){$t->id();$t->foreignId('booking_id')->constrained()->cascadeOnDelete();$t->foreignId('vendor_id')->constrained()->cascadeOnDelete();$t->timestamps();$t->unique(['booking_id','vendor_id']);});
  Schema::create('event_tasks', function(Blueprint $t){$t->id();$t->foreignId('booking_id')->constrained()->cascadeOnDelete();$t->string('title');$t->date('due_date')->nullable();$t->boolean('is_completed')->default(false);$t->text('notes')->nullable();$t->timestamps();});
  Schema::create('payments', function(Blueprint $t){$t->id();$t->foreignId('booking_id')->constrained()->cascadeOnDelete();$t->decimal('amount',14,2);$t->date('payment_date');$t->string('method');$t->string('status')->default('Terverifikasi');$t->string('reference')->nullable();$t->timestamps();});
 }
 public function down(): void { foreach(['payments','event_tasks','booking_vendor','bookings','vendors','wedding_packages','couples'] as $table) Schema::dropIfExists($table); }
};
