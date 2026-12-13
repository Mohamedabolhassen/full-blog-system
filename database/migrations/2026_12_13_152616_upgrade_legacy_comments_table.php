<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table): void {
            $table->string('author_name')->nullable();
            $table->text('content')->nullable();
            $table->foreignId('user_id')->nullable()->change();
        });

        DB::table('comments')->orderBy('id')->chunk(100, function (Collection $comments): void {
            // ننقل الاسم والنص قبل اعتماد الحقول الجديدة.
            foreach ($comments as $comment) {
                $authorName = DB::table('users')
                    ->where('id', $comment->user_id)
                    ->value('name') ?? 'زائر';

                DB::table('comments')
                    ->where('id', $comment->id)
                    ->update([
                        'author_name' => $authorName,
                        'content' => $comment->body,
                    ]);
            }
        });

        Schema::table('comments', function (Blueprint $table): void {
            $table->string('author_name')->nullable(false)->change();
            $table->text('content')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('comments')->whereNull('user_id')->exists()) {
            throw new RuntimeException('Comments with no legacy user cannot be safely rolled back.');
        }

        Schema::table('comments', function (Blueprint $table): void {
            $table->dropColumn(['author_name', 'content']);
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
