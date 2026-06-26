<?php
// Run: php artisan make:migration create_donor_responses_table
// Then replace the content with this:

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donor_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('blood_type', 5);
            $table->enum('response', ['yes', 'no'])->nullable();
            $table->timestamps();
            $table->index(['user_id', 'blood_type']);
        });

        // One-time secure token so donors can reply without logging in
        if (! Schema::hasColumn('users', 'response_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('response_token', 64)->nullable()->unique()->after('blood_type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('donor_responses');
    }
};

// ── After migrating, seed tokens on existing users (run once in tinker) ──────
// User::whereNull('response_token')->each(fn($u) =>
//     $u->update(['response_token' => Str::random(64)])
// );
//
// ── Add this to your User model so new users always get a token ──────────────
// protected static function booted(): void {
//     static::creating(fn($u) => $u->response_token ??= Str::random(64));
// }