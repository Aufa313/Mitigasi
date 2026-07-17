-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: sistem_kebencanaan
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `laporan_bencana`
--

DROP TABLE IF EXISTS `laporan_bencana`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `laporan_bencana` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `nama_pelapor` varchar(100) NOT NULL,
  `jenis_bencana` varchar(100) NOT NULL,
  `lokasi_wilayah` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `status_darurat` varchar(20) NOT NULL,
  `status_penanganan` varchar(50) NOT NULL DEFAULT 'Menunggu Verifikasi',
  `foto` varchar(255) DEFAULT NULL,
  `tanggal_lapor` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `laporan_bencana`
--

LOCK TABLES `laporan_bencana` WRITE;
/*!40000 ALTER TABLE `laporan_bencana` DISABLE KEYS */;
/*!40000 ALTER TABLE `laporan_bencana` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logistik_bencana`
--

DROP TABLE IF EXISTS `logistik_bencana`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `logistik_bencana` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `kategori` varchar(80) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0,
  `satuan` varchar(30) NOT NULL,
  `lokasi` varchar(120) NOT NULL,
  `batas_minimum` int(11) NOT NULL DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logistik_bencana`
--

LOCK TABLES `logistik_bencana` WRITE;
/*!40000 ALTER TABLE `logistik_bencana` DISABLE KEYS */;
INSERT INTO `logistik_bencana` VALUES (1,'Beras','Pangan',120,'kg','Gudang Utama',50,'Prioritas untuk dapur umum','2026-07-08 09:07:04'),(2,'Air Mineral','Pangan',80,'dus','Posko Utama',40,'Siap distribusi','2026-07-08 09:07:04'),(3,'Selimut','Sandang',35,'pcs','Gudang Barat',60,'Perlu pengadaan tambahan','2026-07-08 09:07:04'),(4,'Obat P3K','Kesehatan',24,'paket','Posko Kesehatan',20,'Untuk tindakan awal','2026-07-08 09:07:04');
/*!40000 ALTER TABLE `logistik_bencana` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posko_bencana`
--

DROP TABLE IF EXISTS `posko_bencana`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posko_bencana` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) NOT NULL,
  `wilayah` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `lat` decimal(10,7) NOT NULL,
  `lng` decimal(10,7) NOT NULL,
  `kapasitas` int(11) NOT NULL DEFAULT 0,
  `terisi` int(11) NOT NULL DEFAULT 0,
  `kontak` varchar(50) NOT NULL,
  `penanggung_jawab` varchar(100) NOT NULL,
  `fasilitas` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Aktif',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posko_bencana`
--

LOCK TABLES `posko_bencana` WRITE;
/*!40000 ALTER TABLE `posko_bencana` DISABLE KEYS */;
INSERT INTO `posko_bencana` VALUES (1,'Posko Utama Kantor Kecamatan','Jakarta Pusat','Jl. Medan Merdeka Selatan No. 8, Gambir',-6.1805000,106.8284000,250,84,'0812-1000-2401','BPBD Wilayah Pusat','Dapur umum, Air bersih, Tenaga medis, Toilet darurat','Aktif','2026-07-08 09:07:04'),(2,'Posko Evakuasi Gelanggang Remaja','Jakarta Timur','Jl. Otista Raya, Jatinegara',-6.2264000,106.8661000,180,45,'0812-1000-2402','Petugas Siaga Timur','Area tidur, Logistik, Ambulans siaga','Aktif','2026-07-08 09:07:04'),(3,'Posko Kesehatan Puskesmas Siaga','Jakarta Selatan','Jl. Wijaya I, Kebayoran Baru',-6.2447000,106.8008000,90,31,'0812-1000-2403','Tim Kesehatan Lapangan','Tenaga medis, Obat dasar, Ruang laktasi','Aktif','2026-07-08 09:07:04'),(4,'Posko Logistik Gudang Kota','Jakarta Barat','Jl. Daan Mogot, Cengkareng',-6.1542000,106.7290000,320,120,'0812-1000-2404','Koordinator Logistik Barat','Makanan siap saji, Selimut, Tenda keluarga, Air minum','Aktif','2026-07-08 09:07:04'),(5,'Posko Sementara Balai Warga','Jakarta Utara','Jl. Yos Sudarso, Tanjung Priok',-6.1298000,106.8316000,150,138,'0812-1000-2405','Relawan Kelurahan','Area istirahat, Dapur umum, Pengisian daya','Hampir Penuh','2026-07-08 09:07:04');
/*!40000 ALTER TABLE `posko_bencana` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `relawan_bencana`
--

DROP TABLE IF EXISTS `relawan_bencana`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `relawan_bencana` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `kontak` varchar(50) NOT NULL,
  `keahlian` varchar(80) NOT NULL,
  `wilayah` varchar(100) NOT NULL,
  `kelompok` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Aktif',
  `catatan` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `relawan_bencana`
--

LOCK TABLES `relawan_bencana` WRITE;
/*!40000 ALTER TABLE `relawan_bencana` DISABLE KEYS */;
INSERT INTO `relawan_bencana` VALUES (1,'Andi Pratama','0812-2000-1001','Evakuasi','Jakarta Timur','Tim Evakuasi A','Aktif','Siap tugas malam','2026-07-08 09:07:04'),(2,'Siti Rahma','0812-2000-1002','Kesehatan','Jakarta Selatan','Tim Medis','Aktif','Perawat','2026-07-08 09:07:04'),(3,'Budi Santoso','0812-2000-1003','Logistik','Jakarta Barat','Tim Logistik','Siaga','Koordinator distribusi','2026-07-08 09:07:04');
/*!40000 ALTER TABLE `relawan_bencana` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Administrator','admin','admin','admin'),(2,'Warga Biasa','warga','warga','warga'),(3,'Petugas Kebencanaan','petugas','petugas','petugas');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-08 17:30:57
