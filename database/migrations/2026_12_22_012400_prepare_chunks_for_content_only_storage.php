<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('chunks')) {
            return;
        }

        Schema::table('chunks', function (Blueprint $table) {
            if (! Schema::hasColumn('chunks', 'content')) {
                $table->text('content')->nullable();
            }
        });

        if (Schema::hasColumn('chunks', 'answer') || Schema::hasColumn('chunks', 'question')) {
            DB::table('chunks')->orderBy('id')->each(function (object $chunk): void {
                $content = trim(implode("\n\n", array_filter([
                    $chunk->question ?? null,
                    $chunk->answer ?? null,
                ])));

                DB::table('chunks')->where('id', $chunk->id)->update([
                    'content' => $content !== '' ? $content : ($chunk->content ?? ''),
                ]);
            });
        }

        DB::statement('ALTER TABLE chunks ALTER COLUMN embedding DROP NOT NULL');

        Schema::table('chunks', function (Blueprint $table) {
            if (Schema::hasColumn('chunks', 'question')) {
                $table->dropColumn('question');
            }

            if (Schema::hasColumn('chunks', 'answer')) {
                $table->dropColumn('answer');
            }
        });

        DB::statement('ALTER TABLE chunks ALTER COLUMN content SET NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('chunks')) {
            return;
        }

        Schema::table('chunks', function (Blueprint $table) {
            if (! Schema::hasColumn('chunks', 'question')) {
                $table->text('question')->nullable();
            }

            if (! Schema::hasColumn('chunks', 'answer')) {
                $table->text('answer')->nullable();
            }
        });

        if (Schema::hasColumn('chunks', 'content')) {
            DB::table('chunks')->orderBy('id')->each(function (object $chunk): void {
                DB::table('chunks')->where('id', $chunk->id)->update([
                    'answer' => $chunk->content,
                ]);
            });

            Schema::table('chunks', function (Blueprint $table) {
                $table->dropColumn('content');
            });
        }
    }
};
