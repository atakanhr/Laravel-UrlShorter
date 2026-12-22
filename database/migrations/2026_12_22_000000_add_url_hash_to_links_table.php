<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->string('url', 2048)->change();
            $table->string('code', 12)->nullable()->change();
            $table->char('url_hash', 64)->nullable();
        });

        // Old data may hold the same URL twice. Both codes must keep working,
        // so only the oldest row gets the hash and is reused from now on.
        $seen = [];

        foreach (DB::table('links')->orderBy('id')->lazy() as $link) {
            $hash = hash('sha256', $link->url);

            DB::table('links')->where('id', $link->id)->update([
                'url_hash' => isset($seen[$hash]) ? null : $hash,
                'code' => $link->code ?: base_convert((string) $link->id, 10, 36),
            ]);

            $seen[$hash] = true;
        }

        Schema::table('links', function (Blueprint $table) {
            $table->unique('url_hash');
            $table->unique('code');
        });
    }

    public function down(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->dropUnique(['url_hash']);
            $table->dropUnique(['code']);
        });

        Schema::table('links', function (Blueprint $table) {
            $table->dropColumn('url_hash');
            $table->string('code', 12)->nullable(false)->change();
            $table->string('url', 255)->change();
        });
    }
};
