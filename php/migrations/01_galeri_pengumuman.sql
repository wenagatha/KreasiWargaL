-- Alternatif migrasi untuk phpMyAdmin (MariaDB/XAMPP). Hanya menambah, aman dijalankan ulang.
-- Pilih database db_kemenham lebih dulu, lalu tab SQL / Import.

ALTER TABLE `karya`
  ADD COLUMN IF NOT EXISTS `tampil_galeri` TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `peringkat` VARCHAR(40) NULL;

CREATE TABLE IF NOT EXISTS `pengumuman` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `isi` TEXT NOT NULL,
  `kategori` VARCHAR(20) NOT NULL DEFAULT 'umum',
  `lomba_id` TINYINT UNSIGNED NULL,
  `disematkan` TINYINT(1) NOT NULL DEFAULT 0,
  `dipublikasi` TINYINT(1) NOT NULL DEFAULT 1,
  `penulis` VARCHAR(120) NOT NULL DEFAULT '',
  `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
