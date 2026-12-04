<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
        });

        $userId = User::query()->first()?->id;

        if ($userId !== null) {
            DB::table('alumnos')->whereNull('user_id')->update(['user_id' => $userId]);
        }

        Schema::table('alumnos', function (Blueprint $table) {
            $table->unique(['user_id', 'numero_control']);
        });
    }

    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'numero_control']);
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
