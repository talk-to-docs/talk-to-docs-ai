<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropUnique(['filename']);
            $table->string('path')->nullable()->after('filename');
        });

        foreach (DB::table('documents')->get() as $document) {
            DB::table('documents')->where('id', $document->id)->update([
                'path' => $document->filename,
                'filename' => basename($document->filename),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn('path');
        });
    }
};
