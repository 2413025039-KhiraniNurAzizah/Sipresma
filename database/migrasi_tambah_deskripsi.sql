-- =====================================================================
-- Migrasi: Tambah kolom deskripsi di tabel prestasi
-- SIPRESMA-PTI v5 → v6
-- Jalanin sekali via phpMyAdmin setelah import database utama.
-- =====================================================================

USE sipresma_pti;

ALTER TABLE `prestasi`
ADD COLUMN `deskripsi` TEXT DEFAULT NULL AFTER `foto`;