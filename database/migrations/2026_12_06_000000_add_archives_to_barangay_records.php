<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  foreach (['requests','announcements','feedback'] as $table) if (!Schema::hasColumn($table,'archived_at')) Schema::table($table,fn(Blueprint $t)=>$t->timestamp('archived_at')->nullable());
 }
 public function down(): void {
  foreach (['requests','announcements','feedback'] as $table) if (Schema::hasColumn($table,'archived_at')) Schema::table($table,fn(Blueprint $t)=>$t->dropColumn('archived_at'));
 }
};
