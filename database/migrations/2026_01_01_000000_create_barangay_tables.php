<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users',function(Blueprint $t){$t->string('username')->unique()->nullable();$t->string('role')->default('resident');$t->string('position')->nullable();$t->string('address')->nullable();$t->string('contact')->nullable();});
  Schema::create('requests',function(Blueprint $t){$t->id();$t->string('reference')->unique();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('type');$t->text('purpose');$t->unsignedTinyInteger('copies')->default(1);$t->date('pickup_date')->nullable();$t->string('status')->default('Pending');$t->text('remarks')->nullable();$t->timestamps();});
  Schema::create('announcements',function(Blueprint $t){$t->id();$t->string('title');$t->text('body');$t->string('photo')->nullable();$t->foreignId('author_id')->constrained('users');$t->timestamps();});
  Schema::create('feedback',function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();$t->string('category');$t->text('message');$t->text('reply')->nullable();$t->foreignId('replied_by')->nullable()->constrained('users')->nullOnDelete();$t->timestamp('replied_at')->nullable();$t->timestamps();});
  Schema::create('availability',function(Blueprint $t){$t->id();$t->foreignId('official_id')->constrained('users')->cascadeOnDelete();$t->date('day');$t->string('status');$t->string('note')->nullable();$t->unique(['official_id','day']);});
 }
 public function down(): void {Schema::dropIfExists('availability');Schema::dropIfExists('feedback');Schema::dropIfExists('announcements');Schema::dropIfExists('requests');Schema::table('users',function(Blueprint $t){$t->dropUnique(['username']);$t->dropColumn(['username','role','position','address','contact']);});}
};
