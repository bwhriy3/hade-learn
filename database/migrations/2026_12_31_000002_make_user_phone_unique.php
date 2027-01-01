<?php

use App\Support\PhoneNumber;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bring existing numbers to one format. If two accounts share a number, the tutor
        // (who needs one) or the older account keeps it.
        $seen = [];
        $users = DB::table('users')->whereNotNull('phone')->get(['id', 'role', 'phone'])
            ->sortBy(fn ($user) => [$user->role === 'tutor' ? 0 : 1, $user->id]);

        foreach ($users as $user) {
            $phone = PhoneNumber::normalize($user->phone);
            $phone = isset($seen[$phone]) ? null : $phone;
            $seen[$phone] = true;

            DB::table('users')->where('id', $user->id)->update(['phone' => $phone]);
        }

        Schema::table('users', fn (Blueprint $table) => $table->unique('phone'));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropUnique(['phone']));
    }
};
