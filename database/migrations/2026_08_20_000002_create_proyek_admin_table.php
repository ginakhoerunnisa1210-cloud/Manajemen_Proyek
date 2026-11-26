<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void { Schema::create('proyek_admin', function(Blueprint $table){ $table->id(); $table->foreignId('proyek_id')->constrained('proyeks')->cascadeOnDelete(); $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); $table->timestamps(); $table->unique(['proyek_id','user_id']); }); DB::table('users')->where('role','admin')->orderBy('id')->each(function($user){ DB::table('proyeks')->orderBy('id')->each(function($proyek) use ($user){ DB::table('proyek_admin')->insertOrIgnore(['proyek_id'=>$proyek->id,'user_id'=>$user->id,'created_at'=>now(),'updated_at'=>now()]); }); }); }
 public function down(): void { Schema::dropIfExists('proyek_admin'); }
};
