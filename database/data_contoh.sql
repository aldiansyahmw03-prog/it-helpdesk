-- ============================================================
-- Data contoh (DUMMY) untuk mencoba dashboard, daftar tiket, dan laporan.
-- Lokasi : helpdesk-it/database/data_contoh.sql
-- Syarat : helpdesk_it.sql sudah diimpor lebih dulu.
-- Catatan: JALANKAN SEKALI SAJA, dan JANGAN dipakai di data sungguhan.
--          Semua nama, unit, dan laporan di bawah hanya contoh rekaan.
-- Akun tambahan: teknisi2 (password teknisi123)
-- ============================================================

USE helpdesk_it;
SET NAMES utf8mb4;

INSERT IGNORE INTO users (employee_id, name, username, password, role, department, phone) VALUES
    ('TEK002', 'Teknisi 2', 'teknisi2', '$2y$10$CiWYePpX5VgAqpQvI7rAhOAH76WWD.jPA/x4C.GB8ZjR43RNA9gF.', 'technician', 'IT Support', NULL);

SET @t1 = (SELECT id FROM users WHERE username = 'teknisi1');
SET @t2 = (SELECT id FROM users WHERE username = 'teknisi2');

-- Tiket contoh 1
SET @c = NOW() - INTERVAL 40 DAY - INTERVAL 2 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(1, 4, '0')), MD5(CONCAT('contoh-', 1, RAND())), 'Karyawan 1', 'Keuangan', @t1, (SELECT id FROM categories WHERE category_name = 'Printer'), 'Printer tidak bisa mencetak', 'Printer menampilkan pesan offline dan dokumen tertahan di antrean cetak.', 'Gedung A, Lt. 2', 'medium', 'completed', 'Kabel USB dilonggarkan dan driver dipasang ulang. Printer kembali online dan dapat mencetak.', NULL, @c, @c + INTERVAL 180 MINUTE, @c + INTERVAL 180 MINUTE);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t1, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t1, 'in_progress', 'in_progress', 'Cek kabel dan status driver, antrean cetak dibersihkan.', 1, @c + INTERVAL 30 MINUTE),
    (@tid, @t1, 'in_progress', 'completed', 'Kabel USB dilonggarkan dan driver dipasang ulang. Printer kembali online dan dapat mencetak.', 0, @c + INTERVAL 180 MINUTE);

-- Tiket contoh 2
SET @c = NOW() - INTERVAL 34 DAY - INTERVAL 3 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(2, 4, '0')), MD5(CONCAT('contoh-', 2, RAND())), 'Karyawan 2', 'SDM', @t2, (SELECT id FROM categories WHERE category_name = 'Jaringan'), 'Internet lambat di ruang rapat', 'Koneksi internet sangat lambat saat rapat, halaman sering gagal dimuat.', 'Gedung B, Lt. 1', 'high', 'completed', 'Access point diatur ulang dan kanal Wi-Fi diganti. Kecepatan kembali normal.', NULL, @c, @c + INTERVAL 240 MINUTE, @c + INTERVAL 240 MINUTE);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t2, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t2, 'in_progress', 'in_progress', 'Ditemukan banyak perangkat pada kanal yang sama.', 1, @c + INTERVAL 30 MINUTE),
    (@tid, @t2, 'in_progress', 'completed', 'Access point diatur ulang dan kanal Wi-Fi diganti. Kecepatan kembali normal.', 0, @c + INTERVAL 240 MINUTE);

-- Tiket contoh 3
SET @c = NOW() - INTERVAL 28 DAY - INTERVAL 1 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(3, 4, '0')), MD5(CONCAT('contoh-', 3, RAND())), 'Karyawan 3', 'Administrasi', @t1, (SELECT id FROM categories WHERE category_name = 'Hardware'), 'Komputer sering restart sendiri', 'Komputer restart tanpa peringatan beberapa kali sehari.', 'Gedung A, Lt. 3', 'medium', 'completed', 'Kipas prosesor dibersihkan dan pasta termal diganti. Komputer stabil setelah diuji 1 hari.', NULL, @c, @c + INTERVAL 1500 MINUTE, @c + INTERVAL 1500 MINUTE);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t1, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t1, 'in_progress', 'in_progress', 'Suhu prosesor tinggi saat beban ringan.', 1, @c + INTERVAL 30 MINUTE),
    (@tid, @t1, 'in_progress', 'completed', 'Kipas prosesor dibersihkan dan pasta termal diganti. Komputer stabil setelah diuji 1 hari.', 0, @c + INTERVAL 1500 MINUTE);

-- Tiket contoh 4
SET @c = NOW() - INTERVAL 21 DAY - INTERVAL 4 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(4, 4, '0')), MD5(CONCAT('contoh-', 4, RAND())), 'Karyawan 1', 'Keuangan', @t2, (SELECT id FROM categories WHERE category_name = 'Software'), 'Aplikasi tidak dapat dibuka setelah update', 'Setelah pembaruan sistem, aplikasi kerja menampilkan pesan error saat dibuka.', 'Gedung A, Lt. 2', 'low', 'completed', 'Aplikasi dipasang ulang dan pembaruan yang bermasalah dibatalkan.', NULL, @c, @c + INTERVAL 120 MINUTE, @c + INTERVAL 120 MINUTE);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t2, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t2, 'in_progress', 'completed', 'Aplikasi dipasang ulang dan pembaruan yang bermasalah dibatalkan.', 0, @c + INTERVAL 120 MINUTE);

-- Tiket contoh 5
SET @c = NOW() - INTERVAL 17 DAY - INTERVAL 5 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(5, 4, '0')), MD5(CONCAT('contoh-', 5, RAND())), 'Karyawan 3', 'Administrasi', @t1, (SELECT id FROM categories WHERE category_name = 'Lainnya'), 'Permintaan instalasi game', 'Mohon dipasangkan game di komputer kerja.', 'Gedung A, Lt. 3', 'low', 'rejected', NULL, 'Permintaan instalasi game bukan kendala teknis dan tidak termasuk layanan IT.', @c, @c + INTERVAL 20 MINUTE, NULL);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t1, 'pending', 'rejected', 'Permintaan instalasi game bukan kendala teknis dan tidak termasuk layanan IT.', 0, @c + INTERVAL 20 MINUTE);

-- Tiket contoh 6
SET @c = NOW() - INTERVAL 12 DAY - INTERVAL 2 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(6, 4, '0')), MD5(CONCAT('contoh-', 6, RAND())), 'Karyawan 3', 'Administrasi', @t2, (SELECT id FROM categories WHERE category_name = 'Jaringan'), 'Kabel LAN ruang rapat rusak', 'Kabel LAN ke komputer di ruang rapat putus sehingga tidak dapat mengakses jaringan.', 'Gedung A, Lt. 3', 'urgent', 'completed', 'Kabel LAN diganti baru dan konektor dipasang ulang. Jaringan kembali normal.', NULL, @c, @c + INTERVAL 90 MINUTE, @c + INTERVAL 90 MINUTE);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t2, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t2, 'in_progress', 'in_progress', 'Kabel terjepit pintu ruangan.', 1, @c + INTERVAL 30 MINUTE),
    (@tid, @t2, 'in_progress', 'completed', 'Kabel LAN diganti baru dan konektor dipasang ulang. Jaringan kembali normal.', 0, @c + INTERVAL 90 MINUTE);

-- Tiket contoh 7
SET @c = NOW() - INTERVAL 9 DAY - INTERVAL 3 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(7, 4, '0')), MD5(CONCAT('contoh-', 7, RAND())), 'Karyawan 2', 'SDM', @t1, (SELECT id FROM categories WHERE category_name = 'Printer'), 'Hasil cetak pudar dan bergaris', 'Hasil cetak terlihat pudar dengan garis putih memanjang.', 'Gedung B, Lt. 1', 'medium', 'completed', 'Cartridge dibersihkan dan diganti. Hasil cetak kembali jelas.', NULL, @c, @c + INTERVAL 200 MINUTE, @c + INTERVAL 200 MINUTE);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t1, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t1, 'in_progress', 'completed', 'Cartridge dibersihkan dan diganti. Hasil cetak kembali jelas.', 0, @c + INTERVAL 200 MINUTE);

-- Tiket contoh 8
SET @c = NOW() - INTERVAL 6 DAY - INTERVAL 1 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(8, 4, '0')), MD5(CONCAT('contoh-', 8, RAND())), 'Karyawan 5', 'Logistik', @t2, (SELECT id FROM categories WHERE category_name = 'Software'), 'Email tidak bisa login', 'Muncul pesan kata sandi salah padahal kata sandi sudah benar.', 'Gedung C, Lt. 1', 'medium', 'completed', 'Kata sandi email direset dan sesi login lama dihapus. Email dapat dibuka kembali.', NULL, @c, @c + INTERVAL 150 MINUTE, @c + INTERVAL 150 MINUTE);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t2, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t2, 'in_progress', 'in_progress', 'Akun terkunci setelah beberapa kali percobaan gagal.', 1, @c + INTERVAL 30 MINUTE),
    (@tid, @t2, 'in_progress', 'completed', 'Kata sandi email direset dan sesi login lama dihapus. Email dapat dibuka kembali.', 0, @c + INTERVAL 150 MINUTE);

-- Tiket contoh 9
SET @c = NOW() - INTERVAL 3 DAY - INTERVAL 2 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(9, 4, '0')), MD5(CONCAT('contoh-', 9, RAND())), 'Karyawan 4', 'Keuangan', @t1, (SELECT id FROM categories WHERE category_name = 'Jaringan'), 'Wi-Fi lantai 2 putus-putus', 'Koneksi Wi-Fi di lantai 2 sering terputus sejak Senin, terutama di area ruang keuangan.', 'Gedung A, Lt. 2', 'high', 'in_progress', NULL, NULL, @c, @c + INTERVAL 20 MINUTE, NULL);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t1, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t1, 'in_progress', 'in_progress', 'Access point lantai 2 bermasalah, perlu penggantian.', 1, @c + INTERVAL 30 MINUTE);

-- Tiket contoh 10
SET @c = NOW() - INTERVAL 2 DAY - INTERVAL 4 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(10, 4, '0')), MD5(CONCAT('contoh-', 10, RAND())), 'Karyawan 5', 'Logistik', @t2, (SELECT id FROM categories WHERE category_name = 'Software'), 'Aplikasi absensi error', 'Aplikasi absensi menampilkan error saat menyimpan data kehadiran.', 'Gedung C, Lt. 1', 'urgent', 'in_progress', NULL, NULL, @c, @c + INTERVAL 20 MINUTE, NULL);
SET @tid = LAST_INSERT_ID();
INSERT INTO ticket_history (ticket_id, user_id, old_status, new_status, notes, is_internal, created_at) VALUES
    (@tid, @t2, 'pending', 'in_progress', 'Tiket diambil oleh teknisi.', 0, @c + INTERVAL 10 MINUTE),
    (@tid, @t2, 'in_progress', 'in_progress', 'Log aplikasi menunjukkan koneksi database timeout.', 1, @c + INTERVAL 30 MINUTE);

-- Tiket contoh 11
SET @c = NOW() - INTERVAL 2 DAY - INTERVAL 3 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(11, 4, '0')), MD5(CONCAT('contoh-', 11, RAND())), 'Karyawan 2', 'SDM', NULL, (SELECT id FROM categories WHERE category_name = 'Software'), 'Email tidak bisa login', 'Email tidak bisa dibuka sejak pagi, muncul pesan error autentikasi.', 'Gedung B, Lt. 1', 'high', 'pending', NULL, NULL, @c, @c, NULL);
SET @tid = LAST_INSERT_ID();

-- Tiket contoh 12
SET @c = NOW() - INTERVAL 1 DAY - INTERVAL 3 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(12, 4, '0')), MD5(CONCAT('contoh-', 12, RAND())), 'Karyawan 1', 'Keuangan', NULL, (SELECT id FROM categories WHERE category_name = 'Printer'), 'Printer tidak bisa mencetak', 'Printer menyala tetapi dokumen tidak keluar sama sekali.', 'Gedung A, Lt. 2', 'medium', 'pending', NULL, NULL, @c, @c, NULL);
SET @tid = LAST_INSERT_ID();

-- Tiket contoh 13
SET @c = NOW() - INTERVAL 1 DAY - INTERVAL 1 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(13, 4, '0')), MD5(CONCAT('contoh-', 13, RAND())), 'Karyawan 3', 'Administrasi', NULL, (SELECT id FROM categories WHERE category_name = 'Jaringan'), 'Kabel LAN ruang rapat rusak', 'Kabel LAN di ruang rapat lantai 3 terlihat rusak dan longgar.', 'Gedung A, Lt. 3', 'low', 'pending', NULL, NULL, @c, @c, NULL);
SET @tid = LAST_INSERT_ID();

-- Tiket contoh 14
SET @c = NOW() - INTERVAL 4 HOUR;
INSERT INTO tickets (ticket_number, tracking_token, reporter_name, reporter_unit, technician_id, category_id, title, description, location, priority, status, resolution_notes, rejection_reason, created_at, updated_at, completed_at) VALUES (CONCAT('TKT-', DATE_FORMAT(@c, '%Y%m%d'), '-', LPAD(14, 4, '0')), MD5(CONCAT('contoh-', 14, RAND())), 'Karyawan 4', 'Keuangan', NULL, (SELECT id FROM categories WHERE category_name = 'Hardware'), 'Laptop lambat saat dibuka', 'Laptop butuh waktu sangat lama untuk menyala dan membuka aplikasi.', 'Gedung A, Lt. 2', 'low', 'pending', NULL, NULL, @c, @c, NULL);
SET @tid = LAST_INSERT_ID();
