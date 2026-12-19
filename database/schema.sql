-- ============================================================================
-- Simple Presence System (Simple-Presence-Sys) - demo database
--
-- All data below is made-up demo data. Nothing here comes from a real system.
--
-- IMPORTANT
--  * Table and column names are the ones the PHP code uses (app/Models).
--    They are Indonesian (pegawai = employee, jabatan = position,
--    presensi = attendance, ketidakhadiran = absence, ...). Do not rename
--    them unless you also change the models and controllers.
--  * Role IDs 2 / 3 / 4 are hard-coded in app/Controllers/Login.php
--    (2 = Admin, 3 = Pejabat/supervisor, 4 = Pegawai/employee).
--  * Role NAMES must stay 'Admin', 'Pejabat', 'Pegawai': the NIP generator
--    maps them to the prefixes ADM-, VIP-, PEG-.
--  * pegawai.jabatan, pegawai.info_presensi and users.role store IDs
--    (foreign-key style), not names.
--  * Demo accounts all use the password  Demo@12345
--    Change or delete them before using this anywhere real.
--
-- Usage:  mysql -u root -p < database/schema.sql
-- ============================================================================

CREATE DATABASE IF NOT EXISTS simple_presence
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE simple_presence;

-- ---------------------------------------------------------------- lookups --

CREATE TABLE IF NOT EXISTS role (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    role VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS jabatan (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    jabatan VARCHAR(255) NOT NULL,            -- position name
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS info_presensi (    -- attendance locations
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_lokasi   VARCHAR(255) NOT NULL,
    alamat_lokasi VARCHAR(255) NOT NULL,
    tipe_lokasi   VARCHAR(50)  NOT NULL,
    latitude      VARCHAR(255) NOT NULL,
    longitude     VARCHAR(255) NOT NULL,
    radius        INT          NOT NULL,      -- meters (radius check is currently not enforced)
    zona_waktu    VARCHAR(255) NOT NULL,
    jam_masuk     TIME         NOT NULL,      -- official start time
    jam_pulang    TIME         NOT NULL,      -- official end time
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS holidays (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `date`      DATE         NOT NULL,
    name        VARCHAR(100) NOT NULL,
    is_national TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------- core tables --

CREATE TABLE IF NOT EXISTS pegawai (          -- employees
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nip             VARCHAR(255) NOT NULL,    -- e.g. PEG-001 / VIP-001 / ADM-001
    nama            VARCHAR(255) NOT NULL,
    jenis_kelamin   VARCHAR(255) NOT NULL,
    alamat          VARCHAR(255) NOT NULL,
    no_hp           VARCHAR(255) NOT NULL,
    jabatan         VARCHAR(255) NOT NULL,    -- jabatan.id
    info_presensi   VARCHAR(255) NOT NULL,    -- info_presensi.id
    role_id         INT UNSIGNED NULL,
    foto            VARCHAR(255) NOT NULL DEFAULT '',
    weekend_allowed TINYINT(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pegawai_nip (nip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS users (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pegawai INT UNSIGNED NOT NULL,
    username   VARCHAR(255) NOT NULL,
    password   VARCHAR(255) NOT NULL,         -- password_hash() output, never plain text
    status     VARCHAR(255) NOT NULL,         -- 'Aktif' = active
    role       VARCHAR(255) NOT NULL,         -- role.id
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    CONSTRAINT fk_users_pegawai FOREIGN KEY (id_pegawai)
        REFERENCES pegawai (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS presensi (         -- attendance records
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pegawai     INT UNSIGNED NOT NULL,
    tanggal_masuk  DATE         NOT NULL,
    jam_masuk      TIME         NOT NULL,
    foto_masuk     VARCHAR(255) NOT NULL,
    tanggal_keluar DATE         NULL DEFAULT NULL,
    jam_keluar     TIME         NOT NULL DEFAULT '00:00:00',  -- 00:00:00 = not checked out yet
    foto_keluar    VARCHAR(255) NOT NULL DEFAULT '',
    PRIMARY KEY (id),
    KEY idx_presensi_pegawai_tanggal (id_pegawai, tanggal_masuk),
    CONSTRAINT fk_presensi_pegawai FOREIGN KEY (id_pegawai)
        REFERENCES pegawai (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS ketidakhadiran (   -- leave / absence requests (also used by overtime requests)
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_pegawai       INT UNSIGNED NOT NULL,
    keterangan       VARCHAR(255) NOT NULL,   -- 'Cuti' (leave), 'Izin' (permission), 'Sakit' (sick)
    tanggal          DATE         NOT NULL,
    deskripsi        VARCHAR(255) NOT NULL,
    file             VARCHAR(255) NOT NULL DEFAULT '',   -- uploaded proof
    status_pengajuan VARCHAR(255) NOT NULL DEFAULT 'Pending',  -- Pending / Approved
    PRIMARY KEY (id),
    CONSTRAINT fk_ketidakhadiran_pegawai FOREIGN KEY (id_pegawai)
        REFERENCES pegawai (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ================================================================ DEMO DATA ==

-- Role IDs are fixed on purpose (see header). ID 1 is intentionally unused.
INSERT INTO role (id, role) VALUES
    (2, 'Admin'),
    (3, 'Pejabat'),
    (4, 'Pegawai');

INSERT INTO jabatan (id, jabatan) VALUES
    (1, 'IT Support'),
    (2, 'Staff'),
    (3, 'HR'),
    (4, 'Security'),
    (5, 'Manager');

INSERT INTO info_presensi
    (id, nama_lokasi, alamat_lokasi, tipe_lokasi, latitude, longitude, radius, zona_waktu, jam_masuk, jam_pulang) VALUES
    (1, 'Head Office',   '1 Example Street, Jakarta',  'Head Office',   '-6.175110',  '106.865039', 150, 'WIB', '08:00:00', '16:00:00'),
    (2, 'Branch Office', '2 Sample Avenue, Bandung',   'Branch Office', '-6.917464',  '107.619123', 100, 'WIB', '09:00:00', '15:00:00');

INSERT INTO holidays (id, `date`, name, is_national) VALUES
    (1, '2026-12-25', 'Christmas Day',     1),
    (2, '2027-01-01', 'New Year''s Day',   1),
    (3, '2026-12-24', 'Company Day Off',   0);

INSERT INTO pegawai
    (id, nip, nama, jenis_kelamin, alamat, no_hp, jabatan, info_presensi, role_id, foto, weekend_allowed) VALUES
    (1, 'ADM-001', 'Alice Admin',      'Female', '10 Demo Road',    '080000000001', '1', '1', 2, '', 0),
    (2, 'VIP-001', 'Sam Supervisor',   'Male',   '11 Demo Road',    '080000000002', '5', '1', 3, '', 0),
    (3, 'PEG-001', 'Eve Employee',     'Female', '12 Demo Road',    '080000000003', '2', '1', 4, '', 0),
    (4, 'PEG-002', 'Ben Guard',        'Male',   '13 Demo Road',    '080000000004', '4', '2', 4, '', 1);

-- All four accounts: password  Demo@12345
INSERT INTO users (id, id_pegawai, username, password, status, role) VALUES
    (1, 1, 'admin',      '$2y$10$DY0OD3hD1X9s9rVB.L4jPOHA9OS8AQ8YxWdrJgi6m4GGprQR8/MRq', 'Aktif', '2'),
    (2, 2, 'supervisor', '$2y$10$DY0OD3hD1X9s9rVB.L4jPOHA9OS8AQ8YxWdrJgi6m4GGprQR8/MRq', 'Aktif', '3'),
    (3, 3, 'employee',   '$2y$10$DY0OD3hD1X9s9rVB.L4jPOHA9OS8AQ8YxWdrJgi6m4GGprQR8/MRq', 'Aktif', '4'),
    (4, 4, 'guard',      '$2y$10$DY0OD3hD1X9s9rVB.L4jPOHA9OS8AQ8YxWdrJgi6m4GGprQR8/MRq', 'Aktif', '4');

-- A few attendance rows so the recap pages are not empty (no photos in the demo)
INSERT INTO presensi
    (id_pegawai, tanggal_masuk, jam_masuk, foto_masuk, tanggal_keluar, jam_keluar, foto_keluar) VALUES
    (3, '2026-12-14', '07:56:10', '', '2026-12-14', '16:04:22', ''),
    (3, '2026-12-15', '08:12:45', '', '2026-12-15', '16:01:03', ''),
    (3, '2026-12-16', '08:03:30', '', '2026-12-16', '16:10:51', ''),
    (3, '2026-12-17', '08:25:18', '', '2026-12-17', '16:00:40', ''),
    (3, '2026-12-18', '07:59:02', '', '2026-12-18', '15:58:12', ''),
    (2, '2026-12-17', '08:02:00', '', '2026-12-17', '08:02:00', ''),
    (2, '2026-12-18', '08:01:00', '', '2026-12-18', '08:01:00', '');

INSERT INTO ketidakhadiran (id_pegawai, keterangan, tanggal, deskripsi, file, status_pengajuan) VALUES
    (3, 'Sakit', '2026-12-10', 'Flu, doctor visit',   '', 'Approved'),
    (3, 'Cuti',  '2026-12-28', 'Year-end family trip', '', 'Pending');
