<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Maklumat Permohonan
            $table->string('nama_syarikat');
            $table->string('no_pendaftaran_syarikat')->unique();
            $table->year('tahun_penubuhan');
            $table->text('alamat_syarikat');
            $table->enum('kategori_syarikat', ['Bumiputera', 'GLC', 'Akademik', 'Badan Berkanun', 'Agensi Kerajaan', 'Lain-lain']);
            $table->string('bidang_perniagaan');

            // Maklumat Ketua PROJEK
            $table->string('ketua_nama');
            $table->string('ketua_nokp');
            $table->string('ketua_jawatan');
            $table->string('ketua_emel');
            $table->string('ketua_telefon');
            $table->string('ketua_hp');

            // Maklumat Latar Belakang Syarikat
            $table->text('pengalaman_teknologi_kuantum')->nullable();

            // Maklumat Umum Cadangan Teknologi POC PQC
            $table->string('tajuk_cadangan');
            $table->enum('tahap_trl', ['TRL 1', 'TRL 2', 'TRL 3', 'TRL 4', 'TRL 5', 'TRL 6', 'TRL 7', 'TRL 8', 'TRL 9']);
            $table->enum('skop_projek', ['Keselamatan Data', 'Komunikasi Selamat', 'Kriptografi', 'Lain-lain']);
            $table->text('objektif_projek');
            $table->text('hasil_dijangka');
            $table->string('kategori_cadangan');

            // Sumber dan Keperluan Projek
            $table->boolean('perlukan_geran')->default(false);
            $table->decimal('jumlah_geran', 12, 2)->nullable();
            $table->text('sumber_sokongan')->nullable();
            $table->text('keperluan_khas')->nullable();

            // Status
            $table->enum('status', ['Draf', 'Dikemukakan', 'Semakan', 'Diluluskan', 'Ditolak'])->default('Draf');
            $table->text('catatan_penolakan')->nullable();

            // Dokumen
            $table->string('dokumen_profil_syarikat')->nullable();
            $table->string('dokumen_ssm')->nullable();
            $table->string('dokumen_cv_pasukan')->nullable();
            $table->string('dokumen_cadangan_penuh')->nullable();
            $table->string('dokumen_garis_masa')->nullable();
            $table->string('dokumen_jadual_perancangan')->nullable();

            // Perakuan dan Pengesahan
            $table->string('nama_penandatangan');
            $table->string('jawatan_penandatangan');
            $table->date('tarikh_pengesahan')->nullable();
            $table->string('tandatangan_digital')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan');
    }
};
