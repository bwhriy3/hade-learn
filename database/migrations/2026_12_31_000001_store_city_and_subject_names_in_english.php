<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** English is the main language: names are stored in English and translated in lang/*.json. */
return new class extends Migration
{
    private const NAMES = [
        'cities' => [
            'Lefkoşa' => 'Nicosia', 'Girne' => 'Kyrenia', 'Gazimağusa' => 'Famagusta', 'İskele' => 'Iskele',
        ],
        'subjects' => [
            'Matematik' => 'Mathematics', 'Fizik' => 'Physics', 'Kimya' => 'Chemistry',
            'İngilizce' => 'English', 'Türkçe' => 'Turkish', 'Biyoloji' => 'Biology',
        ],
    ];

    public function up(): void
    {
        foreach (self::NAMES as $table => $names) {
            foreach ($names as $turkish => $english) {
                $this->rename($table, $turkish, $english);
            }
        }
    }

    public function down(): void
    {
        foreach (self::NAMES as $table => $names) {
            foreach ($names as $turkish => $english) {
                $this->rename($table, $english, $turkish);
            }
        }
    }

    private function rename(string $table, string $from, string $to): void
    {
        if (DB::table($table)->where('name', $to)->doesntExist()) {
            DB::table($table)->where('name', $from)->update(['name' => $to]);
        }
    }
};
