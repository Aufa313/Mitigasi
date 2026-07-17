<?php
function dbValue($koneksi, $value)
{
    return mysqli_real_escape_string($koneksi, $value);
}

function countTableRows($koneksi, $table)
{
    $result = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM $table");
    $row = mysqli_fetch_assoc($result);

    return (int) $row['jumlah'];
}

function ensureOperationalTables($koneksi)
{
    mysqli_query(
        $koneksi,
        "CREATE TABLE IF NOT EXISTS posko_bencana (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(150) NOT NULL,
            wilayah VARCHAR(100) NOT NULL,
            alamat TEXT NOT NULL,
            lat DECIMAL(10, 7) NOT NULL,
            lng DECIMAL(10, 7) NOT NULL,
            kapasitas INT NOT NULL DEFAULT 0,
            terisi INT NOT NULL DEFAULT 0,
            kontak VARCHAR(50) NOT NULL,
            penanggung_jawab VARCHAR(100) NOT NULL,
            fasilitas TEXT NOT NULL,
            status VARCHAR(50) NOT NULL DEFAULT 'Aktif',
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );

    mysqli_query(
        $koneksi,
        "CREATE TABLE IF NOT EXISTS logistik_bencana (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(120) NOT NULL,
            kategori VARCHAR(80) NOT NULL,
            jumlah INT NOT NULL DEFAULT 0,
            satuan VARCHAR(30) NOT NULL,
            lokasi VARCHAR(120) NOT NULL,
            batas_minimum INT NOT NULL DEFAULT 0,
            keterangan TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );

    mysqli_query(
        $koneksi,
        "CREATE TABLE IF NOT EXISTS relawan_bencana (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(120) NOT NULL,
            kontak VARCHAR(50) NOT NULL,
            keahlian VARCHAR(80) NOT NULL,
            wilayah VARCHAR(100) NOT NULL,
            kelompok VARCHAR(100) NOT NULL,
            status VARCHAR(50) NOT NULL DEFAULT 'Aktif',
            catatan TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );

    seedPosko($koneksi);
    seedLogistik($koneksi);
    seedRelawan($koneksi);
}

function seedPosko($koneksi)
{
    if(countTableRows($koneksi, 'posko_bencana') > 0){
        return;
    }

    $items = [
        ['Posko Utama Kantor Kecamatan', 'Jakarta Pusat', 'Jl. Medan Merdeka Selatan No. 8, Gambir', -6.1805, 106.8284, 250, 84, '0812-1000-2401', 'BPBD Wilayah Pusat', 'Dapur umum, Air bersih, Tenaga medis, Toilet darurat', 'Aktif'],
        ['Posko Evakuasi Gelanggang Remaja', 'Jakarta Timur', 'Jl. Otista Raya, Jatinegara', -6.2264, 106.8661, 180, 45, '0812-1000-2402', 'Petugas Siaga Timur', 'Area tidur, Logistik, Ambulans siaga', 'Aktif'],
        ['Posko Kesehatan Puskesmas Siaga', 'Jakarta Selatan', 'Jl. Wijaya I, Kebayoran Baru', -6.2447, 106.8008, 90, 31, '0812-1000-2403', 'Tim Kesehatan Lapangan', 'Tenaga medis, Obat dasar, Ruang laktasi', 'Aktif'],
        ['Posko Logistik Gudang Kota', 'Jakarta Barat', 'Jl. Daan Mogot, Cengkareng', -6.1542, 106.7290, 320, 120, '0812-1000-2404', 'Koordinator Logistik Barat', 'Makanan siap saji, Selimut, Tenda keluarga, Air minum', 'Aktif'],
        ['Posko Sementara Balai Warga', 'Jakarta Utara', 'Jl. Yos Sudarso, Tanjung Priok', -6.1298, 106.8316, 150, 138, '0812-1000-2405', 'Relawan Kelurahan', 'Area istirahat, Dapur umum, Pengisian daya', 'Hampir Penuh']
    ];

    foreach($items as $item){
        mysqli_query(
            $koneksi,
            "INSERT INTO posko_bencana
            (nama, wilayah, alamat, lat, lng, kapasitas, terisi, kontak, penanggung_jawab, fasilitas, status)
            VALUES
            ('" . dbValue($koneksi, $item[0]) . "',
             '" . dbValue($koneksi, $item[1]) . "',
             '" . dbValue($koneksi, $item[2]) . "',
             {$item[3]},
             {$item[4]},
             {$item[5]},
             {$item[6]},
             '" . dbValue($koneksi, $item[7]) . "',
             '" . dbValue($koneksi, $item[8]) . "',
             '" . dbValue($koneksi, $item[9]) . "',
             '" . dbValue($koneksi, $item[10]) . "')"
        );
    }
}

function seedLogistik($koneksi)
{
    if(countTableRows($koneksi, 'logistik_bencana') > 0){
        return;
    }

    $items = [
        ['Beras', 'Pangan', 120, 'kg', 'Gudang Utama', 50, 'Prioritas untuk dapur umum'],
        ['Air Mineral', 'Pangan', 80, 'dus', 'Posko Utama', 40, 'Siap distribusi'],
        ['Selimut', 'Sandang', 35, 'pcs', 'Gudang Barat', 60, 'Perlu pengadaan tambahan'],
        ['Obat P3K', 'Kesehatan', 24, 'paket', 'Posko Kesehatan', 20, 'Untuk tindakan awal']
    ];

    foreach($items as $item){
        mysqli_query(
            $koneksi,
            "INSERT INTO logistik_bencana
            (nama, kategori, jumlah, satuan, lokasi, batas_minimum, keterangan)
            VALUES
            ('" . dbValue($koneksi, $item[0]) . "',
             '" . dbValue($koneksi, $item[1]) . "',
             {$item[2]},
             '" . dbValue($koneksi, $item[3]) . "',
             '" . dbValue($koneksi, $item[4]) . "',
             {$item[5]},
             '" . dbValue($koneksi, $item[6]) . "')"
        );
    }
}

function seedRelawan($koneksi)
{
    if(countTableRows($koneksi, 'relawan_bencana') > 0){
        return;
    }

    $items = [
        ['Andi Pratama', '0812-2000-1001', 'Evakuasi', 'Jakarta Timur', 'Tim Evakuasi A', 'Aktif', 'Siap tugas malam'],
        ['Siti Rahma', '0812-2000-1002', 'Kesehatan', 'Jakarta Selatan', 'Tim Medis', 'Aktif', 'Perawat'],
        ['Budi Santoso', '0812-2000-1003', 'Logistik', 'Jakarta Barat', 'Tim Logistik', 'Siaga', 'Koordinator distribusi']
    ];

    foreach($items as $item){
        mysqli_query(
            $koneksi,
            "INSERT INTO relawan_bencana
            (nama, kontak, keahlian, wilayah, kelompok, status, catatan)
            VALUES
            ('" . dbValue($koneksi, $item[0]) . "',
             '" . dbValue($koneksi, $item[1]) . "',
             '" . dbValue($koneksi, $item[2]) . "',
             '" . dbValue($koneksi, $item[3]) . "',
             '" . dbValue($koneksi, $item[4]) . "',
             '" . dbValue($koneksi, $item[5]) . "',
             '" . dbValue($koneksi, $item[6]) . "')"
        );
    }
}
?>
