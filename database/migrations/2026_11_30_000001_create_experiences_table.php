<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->string('organization');
            $table->text('description');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('institution');
            $table->string('degree');
            $table->text('description');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('experiences')->insert([
            'role' => 'Marketing & Design',
            'organization' => 'Generation Girl Yogyakarta',
            'description' => 'Berkontribusi dalam kegiatan organisasi melalui perencanaan strategi pemasaran, pengelolaan desain, serta publikasi untuk mendukung kegiatan komunitas.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('educations')->insert([
            'institution' => 'Universitas Gadjah Mada',
            'degree' => 'D-IV Teknologi Rekayasa Perangkat Lunak',
            'description' => 'Mempelajari pengembangan perangkat lunak, pemrograman, basis data, analisis sistem, serta perancangan aplikasi.',
            'start_date' => '2025-01-01',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
        Schema::dropIfExists('experiences');
    }
};
