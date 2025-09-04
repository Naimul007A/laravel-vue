<?php

use App\Models\Group;
use App\Models\Post;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('selected_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Post::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Group::class)->constrained()->cascadeOnDelete();
            $table->json('additional_data')->nullable();
            $table->integer('order')->default(0);
            $table->dateTime('post_date')->default(now());
            $table->string('selected_type')->nullable();  // main,related
            $table->string('status')->default("pending"); // failed,taken,pending,success,skipped
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('selected_posts');
    }
};
