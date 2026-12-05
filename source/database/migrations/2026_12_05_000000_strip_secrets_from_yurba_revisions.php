<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// older revisions stored whole rows, password hashes and remember tokens included
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('yurba_revisions')) {
            return;
        }

        DB::table('yurba_revisions')
            ->where(fn ($q) => $q->where('data', 'like', '%"password"%')->orWhere('data', 'like', '%"remember_token"%'))
            ->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    $data = json_decode((string) $row->data, true);
                    if (! is_array($data)) {
                        continue;
                    }
                    unset($data['password'], $data['remember_token']);
                    DB::table('yurba_revisions')->where('id', $row->id)->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE)]);
                }
            });
    }

    public function down(): void
    {
    }
};
