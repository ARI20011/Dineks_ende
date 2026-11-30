<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $statements = [
            <<<'SQL'
CREATE TABLE kecamatan (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE faskes (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  kecamatan_id INT NOT NULL,
  nama VARCHAR(150) NOT NULL,
  jenis ENUM('puskesmas','pustu','poskesdes') NOT NULL DEFAULT 'puskesmas',
  rawat ENUM('rawat_inap','non_rawat_inap') NOT NULL,
  akreditasi ENUM('dasar','madya','utama','paripurna') NULL,
  alamat TEXT NULL,
  lat DECIMAL(9,6) NULL,
  lng DECIMAL(9,6) NULL,
  telepon VARCHAR(30) NULL,
  kepala VARCHAR(150) NULL,
  ugd_24jam BOOLEAN NOT NULL DEFAULT FALSE,
  terbit BOOLEAN NOT NULL DEFAULT FALSE,
  deleted_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_faskes_kecamatan (kecamatan_id),
  KEY idx_faskes_nama (nama),
  CONSTRAINT fk_faskes_kecamatan FOREIGN KEY (kecamatan_id) REFERENCES kecamatan(id) ON DELETE RESTRICT,
  CONSTRAINT chk_faskes_lat CHECK (lat BETWEEN -9.5 AND -8.0),
  CONSTRAINT chk_faskes_lng CHECK (lng BETWEEN 121.0 AND 122.5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE COMMENT 'SENSITIF: data pribadi petugas',
  no_telepon VARCHAR(30) NULL COMMENT 'SENSITIF: data pribadi petugas',
  password_hash VARCHAR(255) NOT NULL COMMENT 'SENSITIF: hash bcrypt, jangan pernah ditampilkan',
  role ENUM('super_admin','kepala_dinas','kepala_bidang','admin_yankes','admin_faskes','petugas_sdk','petugas_pengaduan','editor_konten') NOT NULL,
  faskes_id INT NULL,
  aktif BOOLEAN NOT NULL DEFAULT TRUE,
  login_terakhir DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_users_faskes (faskes_id),
  CONSTRAINT fk_users_faskes FOREIGN KEY (faskes_id) REFERENCES faskes(id) ON DELETE RESTRICT,
  CONSTRAINT users_faskes_sesuai_role CHECK (
    (role = 'admin_faskes' AND faskes_id IS NOT NULL)
    OR (role <> 'admin_faskes' AND faskes_id IS NULL)
  )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE audit_log (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  aksi VARCHAR(50) NOT NULL,
  entitas VARCHAR(100) NOT NULL,
  entitas_id INT NULL,
  waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_audit_log_user (user_id),
  KEY idx_audit_log_waktu (waktu),
  CONSTRAINT fk_audit_log_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE fasilitas (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE faskes_fasilitas (
  faskes_id INT NOT NULL,
  fasilitas_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (faskes_id, fasilitas_id),
  KEY idx_faskes_fasilitas_fas (fasilitas_id),
  CONSTRAINT fk_ff_faskes FOREIGN KEY (faskes_id) REFERENCES faskes(id) ON DELETE CASCADE,
  CONSTRAINT fk_ff_fasilitas FOREIGN KEY (fasilitas_id) REFERENCES fasilitas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE jadwal_dokter (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  faskes_id INT NOT NULL,
  nama_dokter VARCHAR(150) NOT NULL,
  spesialis VARCHAR(100) NULL,
  hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_jadwal_dokter_faskes (faskes_id),
  CONSTRAINT fk_jadwal_faskes FOREIGN KEY (faskes_id) REFERENCES faskes(id) ON DELETE CASCADE,
  CONSTRAINT chk_jadwal_jam CHECK (jam_selesai > jam_mulai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE indikator (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  kecamatan_id INT NULL,
  tahun SMALLINT NOT NULL,
  kode VARCHAR(50) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  nilai DECIMAL(12,2) NOT NULL,
  satuan VARCHAR(30) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_indikator_kecamatan (kecamatan_id),
  KEY idx_indikator_tahun_kode (tahun, kode),
  CONSTRAINT fk_indikator_kecamatan FOREIGN KEY (kecamatan_id) REFERENCES kecamatan(id) ON DELETE RESTRICT,
  CONSTRAINT chk_indikator_nilai CHECK (nilai >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE program (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  dibuat_oleh INT NOT NULL,
  judul VARCHAR(200) NOT NULL,
  kategori VARCHAR(100) NULL,
  target VARCHAR(200) NULL,
  status ENUM('direncanakan','berjalan','selesai') NOT NULL DEFAULT 'direncanakan',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_program_dibuat_oleh (dibuat_oleh),
  CONSTRAINT fk_program_user FOREIGN KEY (dibuat_oleh) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE kategori_perizinan (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(30) NOT NULL UNIQUE,
  nama VARCHAR(200) NOT NULL,
  profesi VARCHAR(100) NOT NULL,
  biaya DECIMAL(12,2) NOT NULL DEFAULT 0,
  sla_hari SMALLINT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_kp_biaya CHECK (biaya >= 0),
  CONSTRAINT chk_kp_sla CHECK (sla_hari > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE persyaratan (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  nama VARCHAR(200) NOT NULL,
  wajib BOOLEAN NOT NULL DEFAULT TRUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_persyaratan_kategori (kategori_id),
  CONSTRAINT fk_persyaratan_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_perizinan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE pemohon (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nik VARCHAR(16) NOT NULL UNIQUE COMMENT 'SENSITIF: samarkan di pelacakan publik',
  nama VARCHAR(150) NOT NULL,
  email VARCHAR(150) NULL COMMENT 'SENSITIF: data pribadi pemohon',
  telepon VARCHAR(30) NULL COMMENT 'SENSITIF: data pribadi pemohon',
  no_str VARCHAR(50) NULL COMMENT 'SENSITIF: samarkan di pelacakan publik',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE permohonan_sip (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  no_registrasi VARCHAR(40) NOT NULL UNIQUE,
  pemohon_id INT NOT NULL,
  kategori_id INT NOT NULL,
  faskes_id INT NULL,
  status ENUM('diajukan','validasi_sdmk','telaah_teknis','menunggu_tte','terbit','ditolak') NOT NULL DEFAULT 'diajukan',
  diajukan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  terbit DATETIME NULL,
  file_sip VARCHAR(255) NULL,
  kode_qr VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_permohonan_pemohon (pemohon_id),
  KEY idx_permohonan_kategori (kategori_id),
  KEY idx_permohonan_faskes (faskes_id),
  KEY idx_permohonan_status (status),
  CONSTRAINT fk_sip_pemohon FOREIGN KEY (pemohon_id) REFERENCES pemohon(id) ON DELETE RESTRICT,
  CONSTRAINT fk_sip_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_perizinan(id) ON DELETE RESTRICT,
  CONSTRAINT fk_sip_faskes FOREIGN KEY (faskes_id) REFERENCES faskes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE berkas_permohonan (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  permohonan_id INT NOT NULL,
  persyaratan_id INT NOT NULL,
  file_url VARCHAR(255) NOT NULL,
  terverifikasi BOOLEAN NOT NULL DEFAULT FALSE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_berkas (permohonan_id, persyaratan_id),
  KEY idx_berkas_persyaratan (persyaratan_id),
  CONSTRAINT fk_berkas_permohonan FOREIGN KEY (permohonan_id) REFERENCES permohonan_sip(id) ON DELETE CASCADE,
  CONSTRAINT fk_berkas_persyaratan FOREIGN KEY (persyaratan_id) REFERENCES persyaratan(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE tahapan_permohonan (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  permohonan_id INT NOT NULL,
  diproses_oleh INT NULL,
  urutan SMALLINT NOT NULL,
  nama_tahap VARCHAR(100) NOT NULL,
  status ENUM('menunggu','proses','selesai','ditolak') NOT NULL DEFAULT 'menunggu',
  catatan TEXT NULL,
  selesai DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_tahapan (permohonan_id, urutan),
  KEY idx_tahapan_diproses_oleh (diproses_oleh),
  CONSTRAINT fk_tahapan_permohonan FOREIGN KEY (permohonan_id) REFERENCES permohonan_sip(id) ON DELETE CASCADE,
  CONSTRAINT fk_tahapan_user FOREIGN KEY (diproses_oleh) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT chk_tahapan_urutan CHECK (urutan BETWEEN 1 AND 4)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE kategori_pengaduan (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE pengaduan (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  no_tiket VARCHAR(30) NOT NULL UNIQUE,
  nama VARCHAR(150) NOT NULL,
  whatsapp VARCHAR(30) NULL COMMENT 'SENSITIF: data pribadi pelapor',
  kecamatan_id INT NOT NULL,
  kategori_id INT NOT NULL,
  faskes_id INT NULL,
  isi TEXT NOT NULL,
  status ENUM('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  dibuat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_pengaduan_kecamatan (kecamatan_id),
  KEY idx_pengaduan_kategori (kategori_id),
  KEY idx_pengaduan_faskes (faskes_id),
  KEY idx_pengaduan_status (status),
  CONSTRAINT fk_pengaduan_kecamatan FOREIGN KEY (kecamatan_id) REFERENCES kecamatan(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pengaduan_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_pengaduan(id) ON DELETE RESTRICT,
  CONSTRAINT fk_pengaduan_faskes FOREIGN KEY (faskes_id) REFERENCES faskes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE tanggapan (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  pengaduan_id INT NOT NULL,
  user_id INT NOT NULL,
  isi TEXT NOT NULL,
  dibuat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_tanggapan_pengaduan (pengaduan_id),
  KEY idx_tanggapan_user (user_id),
  CONSTRAINT fk_tanggapan_pengaduan FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE,
  CONSTRAINT fk_tanggapan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE kategori_berita (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE berita (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  penulis_id INT NOT NULL,
  kategori_id INT NOT NULL,
  judul VARCHAR(250) NOT NULL,
  slug VARCHAR(250) NOT NULL UNIQUE,
  isi LONGTEXT NOT NULL,
  gambar VARCHAR(255) NULL,
  status ENUM('draf','review','terbit') NOT NULL DEFAULT 'draf',
  terbit DATETIME NULL,
  deleted_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_berita_penulis (penulis_id),
  KEY idx_berita_kategori (kategori_id),
  KEY idx_berita_status_terbit (status, terbit),
  CONSTRAINT fk_berita_penulis FOREIGN KEY (penulis_id) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_berita_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_berita(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
            <<<'SQL'
CREATE TABLE dokumen (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  diunggah_oleh INT NOT NULL,
  judul VARCHAR(250) NOT NULL,
  kategori VARCHAR(100) NULL,
  format ENUM('pdf','docx','xlsx') NOT NULL,
  ukuran_kb INT NULL,
  file_url VARCHAR(255) NOT NULL,
  jumlah_unduh INT NOT NULL DEFAULT 0,
  deleted_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_dokumen_pengunggah (diunggah_oleh),
  CONSTRAINT fk_dokumen_user FOREIGN KEY (diunggah_oleh) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT chk_dokumen_ukuran CHECK (ukuran_kb >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL,
        ];

        foreach ($statements as $statement) {
            DB::unprepared($statement);
        }
    }

    public function down(): void
    {
        foreach ([
            'dokumen',
            'berita',
            'kategori_berita',
            'tanggapan',
            'pengaduan',
            'kategori_pengaduan',
            'tahapan_permohonan',
            'berkas_permohonan',
            'permohonan_sip',
            'pemohon',
            'persyaratan',
            'kategori_perizinan',
            'program',
            'indikator',
            'jadwal_dokter',
            'faskes_fasilitas',
            'fasilitas',
            'audit_log',
            'users',
            'faskes',
            'kecamatan',
        ] as $table) {
            DB::statement("DROP TABLE {$table}");
        }
    }
};
