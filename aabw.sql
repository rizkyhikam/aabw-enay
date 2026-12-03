-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: aabw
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
-- Table structure for table `akun1s`
--

DROP TABLE IF EXISTS `akun1s`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `akun1s` (
  `id_akun1` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `kode_akun1` varchar(6) NOT NULL,
  `nama_akun1` varchar(20) NOT NULL,
  PRIMARY KEY (`id_akun1`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `akun1s`
--

LOCK TABLES `akun1s` WRITE;
/*!40000 ALTER TABLE `akun1s` DISABLE KEYS */;
INSERT INTO `akun1s` VALUES (1,'1','Aktiva'),(2,'2','Kewajiban'),(3,'3','Modal'),(4,'4','Pendapatan'),(5,'5','Beban');
/*!40000 ALTER TABLE `akun1s` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `akun2s`
--

DROP TABLE IF EXISTS `akun2s`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `akun2s` (
  `id_akun2` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `kode_akun2` int(6) unsigned NOT NULL,
  `nama_akun2` varchar(40) NOT NULL,
  `kode_akun1` int(6) unsigned NOT NULL,
  PRIMARY KEY (`id_akun2`),
  KEY `akun2s_kode_akun1_foreign` (`kode_akun1`),
  CONSTRAINT `akun2s_kode_akun1_foreign` FOREIGN KEY (`kode_akun1`) REFERENCES `akun1s` (`id_akun1`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `akun2s`
--

LOCK TABLES `akun2s` WRITE;
/*!40000 ALTER TABLE `akun2s` DISABLE KEYS */;
INSERT INTO `akun2s` VALUES (1,11,'Aktiva Lancar',1),(2,12,'Aktiva Tetap',1),(3,21,'Utang Jangka Pendek',2),(4,22,'Utang Jangka Panjang',2),(5,31,'Modal Pemilik',3),(6,32,'Prive Pemilik',3),(7,41,'Pendapatan Usaha',4),(8,42,'Pendapatan di Luar Usaha',4),(9,51,'Beban Usaha',5),(10,52,'Beban di Luar Usaha',5);
/*!40000 ALTER TABLE `akun2s` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `akun3s`
--

DROP TABLE IF EXISTS `akun3s`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `akun3s` (
  `id_akun3` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `kode_akun3` int(6) unsigned NOT NULL,
  `nama_akun3` varchar(70) NOT NULL,
  `kode_akun2` int(6) unsigned NOT NULL,
  `kode_akun1` int(6) unsigned NOT NULL,
  PRIMARY KEY (`id_akun3`),
  KEY `akun3s_kode_akun1_foreign` (`kode_akun1`),
  CONSTRAINT `akun3s_kode_akun1_foreign` FOREIGN KEY (`kode_akun1`) REFERENCES `akun1s` (`id_akun1`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `akun3s`
--

LOCK TABLES `akun3s` WRITE;
/*!40000 ALTER TABLE `akun3s` DISABLE KEYS */;
INSERT INTO `akun3s` VALUES (1,1101,'Kas',11,1),(2,1102,'Piutang Usaha',11,1),(3,1103,'Perlengkapan Kantor',11,1),(4,1104,'Sewa Dibayar di muka',11,1),(5,1105,'Asuransi dibayar di muka',11,1),(6,1201,'Peralatan Kantor',12,1),(7,1202,'Akumulasi Penyusutan P.Kantor',12,1),(8,1203,'Tanah',12,1),(9,2101,'Utang Usaha',21,2),(10,2102,'Utang Gaji',21,2),(11,2103,'Pendapatan diterima di muka',21,2),(12,2201,'Utang Hipotek',22,2),(13,2202,'Utang Obligasi',22,2),(14,3101,'Modal Pemilik',31,3),(15,3201,'Prive Tuan Najwan',32,3),(16,4101,'Pendapatan Jasa',41,4),(18,4201,'Pendapatan diluar Usaha',42,4),(19,5101,'Beban Gaji Karyawan',51,5),(20,5102,'Beban Iklan',51,5),(21,5103,'Beban Asuransi',51,5),(22,5104,'Beban Telepon',51,5),(23,5105,'Beban Listrik',51,5),(24,5106,'Beban Sewa',51,5),(25,5107,'Beban Penyusutan Peralatan Kantor',51,5),(26,5108,'Beban Perlengkapan Kantor',51,5),(27,5201,'Beban Bunga',52,5);
/*!40000 ALTER TABLE `akun3s` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contoh`
--

DROP TABLE IF EXISTS `contoh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contoh` (
  `id` int(6) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contoh`
--

LOCK TABLES `contoh` WRITE;
/*!40000 ALTER TABLE `contoh` DISABLE KEYS */;
INSERT INTO `contoh` VALUES (1,'ginar');
/*!40000 ALTER TABLE `contoh` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (3,'2026-09-17-164638','App\\Database\\Migrations\\CreateAkun1','default','App',1789665794,1),(4,'2026-11-09-184841','App\\Database\\Migrations\\CreateAkun2','default','App',1794405880,2),(5,'2026-11-11-120124','App\\Database\\Migrations\\CreateAkun3','default','App',1794405880,2),(9,'2026-11-11-150620','App\\Database\\Migrations\\CreateTransaksi','default','App',1795084870,3),(10,'2026-11-11-150648','App\\Database\\Migrations\\CreateNilai','default','App',1795084902,4),(11,'2026-11-11-150804','App\\Database\\Migrations\\CreateStatus','default','App',1795084902,4),(12,'2026-11-13-013000','App\\Database\\Migrations\\CreatePenyesuaian','default','App',1795084902,4),(13,'2026-11-13-013100','App\\Database\\Migrations\\CreateNilaiPenyesuaian','default','App',1795084902,4),(14,'2026-12-03-000001','App\\Database\\Migrations\\CreateUser','default','App',1796311664,5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_nilai`
--

DROP TABLE IF EXISTS `tbl_nilai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_nilai` (
  `id_nilai` int(5) unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` int(5) unsigned NOT NULL,
  `kode_akun3` int(6) unsigned NOT NULL,
  `debit` float unsigned NOT NULL,
  `kredit` float unsigned NOT NULL,
  `id_status` int(5) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_nilai`),
  KEY `tbl_nilai_id_transaksi_foreign` (`id_transaksi`),
  CONSTRAINT `tbl_nilai_id_transaksi_foreign` FOREIGN KEY (`id_transaksi`) REFERENCES `tbl_transaksi` (`id_transaksi`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_nilai`
--

LOCK TABLES `tbl_nilai` WRITE;
/*!40000 ALTER TABLE `tbl_nilai` DISABLE KEYS */;
INSERT INTO `tbl_nilai` VALUES (3,2,1101,30000000,0,3,'2026-11-12 16:26:02','2026-12-03 14:15:47',NULL),(4,2,1103,3000000,0,3,'2026-11-12 16:26:02','2026-12-03 14:15:47',NULL),(5,2,1201,35000000,0,3,'2026-11-12 16:26:02','2026-12-03 14:15:47',NULL),(6,2,3101,0,68000000,3,'2026-11-12 16:26:02','2026-12-03 14:15:47',NULL),(7,3,1104,15000000,0,2,'2026-12-03 14:18:49','2026-12-03 14:20:35',NULL),(8,3,1101,0,15000000,2,'2026-12-03 14:18:49','2026-12-03 14:20:35',NULL),(9,4,1201,5000000,0,5,'2026-12-03 14:22:47','2026-12-03 14:22:47',NULL),(10,4,2101,0,5000000,5,'2026-12-03 14:22:47','2026-12-03 14:22:47',NULL),(11,5,1101,2000000,0,1,'2026-12-03 14:24:25','2026-12-03 14:24:25',NULL),(12,5,2103,0,2000000,1,'2026-12-03 14:24:25','2026-12-03 14:24:25',NULL),(13,6,1105,4200000,0,2,'2026-12-03 14:25:47','2026-12-03 14:25:47',NULL),(14,6,1101,0,4200000,2,'2026-12-03 14:25:47','2026-12-03 14:25:47',NULL),(15,7,5102,300000,0,2,'2026-12-03 14:27:06','2026-12-03 14:27:06',NULL),(16,7,1101,0,300000,2,'2026-12-03 14:27:06','2026-12-03 14:27:06',NULL),(17,8,2101,2500000,0,2,'2026-12-03 14:28:55','2026-12-03 14:28:55',NULL),(18,8,1101,0,2500000,2,'2026-12-03 14:28:55','2026-12-03 14:28:55',NULL),(19,9,1102,5800000,0,5,'2026-12-03 14:30:57','2026-12-03 14:30:57',NULL),(20,9,4101,0,5800000,5,'2026-12-03 14:30:57','2026-12-03 14:30:57',NULL),(21,10,5101,1250000,0,2,'2026-12-03 14:32:22','2026-12-03 14:32:22',NULL),(22,10,1101,0,1250000,2,'2026-12-03 14:32:22','2026-12-03 14:32:22',NULL),(23,11,1101,5800000,0,1,'2026-12-03 14:33:38','2026-12-03 14:33:38',NULL),(24,11,1102,0,5800000,1,'2026-12-03 14:33:38','2026-12-03 14:33:38',NULL),(25,12,1102,19400000,0,5,'2026-12-03 14:35:00','2026-12-03 14:35:00',NULL),(26,12,4101,0,19400000,5,'2026-12-03 14:35:00','2026-12-03 14:35:00',NULL),(27,13,1103,1200000,0,2,'2026-12-03 14:36:16','2026-12-03 14:36:16',NULL),(28,13,1101,0,1200000,2,'2026-12-03 14:36:16','2026-12-03 14:36:16',NULL),(29,14,5104,350000,0,2,'2026-12-03 14:37:25','2026-12-03 14:37:25',NULL),(30,14,1101,0,350000,2,'2026-12-03 14:37:25','2026-12-03 14:37:25',NULL),(31,15,5105,170000,0,2,'2026-12-03 14:38:30','2026-12-03 14:38:30',NULL),(32,15,1101,0,170000,2,'2026-12-03 14:38:30','2026-12-03 14:38:30',NULL),(33,16,1101,8000000,0,1,'2026-12-03 14:39:39','2026-12-03 14:39:39',NULL),(34,16,1102,0,8000000,1,'2026-12-03 14:39:39','2026-12-03 14:39:39',NULL),(35,17,5101,1250000,0,2,'2026-12-03 14:40:45','2026-12-03 17:24:04',NULL),(36,17,1101,0,1250000,2,'2026-12-03 14:40:45','2026-12-03 17:24:04',NULL),(37,18,1101,11400000,0,1,'2026-12-03 14:41:55','2026-12-03 14:41:55',NULL),(38,18,1102,0,11400000,1,'2026-12-03 14:41:55','2026-12-03 14:41:55',NULL),(39,19,1102,3000000,0,5,'2026-12-03 14:42:51','2026-12-03 14:42:51',NULL),(40,19,4101,0,3000000,5,'2026-12-03 14:42:51','2026-12-03 14:42:51',NULL),(41,20,3201,1200000,0,2,'2026-12-03 14:45:21','2026-12-03 14:45:21',NULL),(42,20,1101,0,1200000,2,'2026-12-03 14:45:21','2026-12-03 14:45:21',NULL);
/*!40000 ALTER TABLE `tbl_nilai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_nilaipenyesuaian`
--

DROP TABLE IF EXISTS `tbl_nilaipenyesuaian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_nilaipenyesuaian` (
  `id` int(5) unsigned NOT NULL AUTO_INCREMENT,
  `id_penyesuaian` int(5) unsigned NOT NULL,
  `kode_akun3` int(6) unsigned NOT NULL,
  `debit` float unsigned NOT NULL,
  `kredit` float unsigned NOT NULL,
  `id_status` int(5) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tbl_nilaipenyesuaian_id_penyesuaian_foreign` (`id_penyesuaian`),
  CONSTRAINT `tbl_nilaipenyesuaian_id_penyesuaian_foreign` FOREIGN KEY (`id_penyesuaian`) REFERENCES `tbl_penyesuaian` (`id_penyesuaian`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_nilaipenyesuaian`
--

LOCK TABLES `tbl_nilaipenyesuaian` WRITE;
/*!40000 ALTER TABLE `tbl_nilaipenyesuaian` DISABLE KEYS */;
INSERT INTO `tbl_nilaipenyesuaian` VALUES (1,1,5106,2500000,0,2,'2026-12-03 14:49:48','2026-12-03 14:50:22',NULL),(2,1,1104,0,2500000,2,'2026-12-03 14:49:48','2026-12-03 14:50:22',NULL),(3,2,5103,350000,0,2,'2026-12-03 14:51:54','2026-12-03 14:51:54',NULL),(4,2,1105,0,350000,2,'2026-12-03 14:51:54','2026-12-03 14:51:54',NULL),(5,3,5107,600000,0,2,'2026-12-03 14:53:44','2026-12-03 14:53:44',NULL),(6,3,1202,0,600000,2,'2026-12-03 14:53:44','2026-12-03 14:53:44',NULL),(7,4,5108,1000000,0,2,'2026-12-03 14:55:07','2026-12-03 14:55:07',NULL),(8,4,1103,0,1000000,2,'2026-12-03 14:55:07','2026-12-03 14:55:07',NULL),(9,5,1102,2500000,0,5,'2026-12-03 15:03:26','2026-12-03 15:03:26',NULL),(10,5,4101,0,2500000,5,'2026-12-03 15:03:26','2026-12-03 15:03:26',NULL);
/*!40000 ALTER TABLE `tbl_nilaipenyesuaian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_penyesuaian`
--

DROP TABLE IF EXISTS `tbl_penyesuaian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_penyesuaian` (
  `id_penyesuaian` int(5) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `nilai` float unsigned NOT NULL,
  `waktu` int(12) unsigned NOT NULL,
  `jumlah` float unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_penyesuaian`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_penyesuaian`
--

LOCK TABLES `tbl_penyesuaian` WRITE;
/*!40000 ALTER TABLE `tbl_penyesuaian` DISABLE KEYS */;
INSERT INTO `tbl_penyesuaian` VALUES (1,'2025-12-31','Penyusutan 1 bulan atas sewa gedung',2500000,1,2500000,NULL,NULL,NULL),(2,'2025-12-31','penyesuaian asuransi dibayar dimuka jadi beban asuransi selama 1 bulan',350000,1,350000,NULL,NULL,NULL),(3,'2025-12-31','Penyusutan peralatan kantor selama 1 bulan (nilai total 40jt nilai residu 10jt, umur ekonomis 5 tahun)',600000,1,600000,NULL,NULL,NULL),(4,'2025-12-31','Perlengkapan kantor yang sudah terpakai selama bulan desember 2025 sebesar 1jt',1000000,1,1000000,NULL,NULL,NULL),(5,'2025-12-31','Pendapatan jasa yang masih harus diterima 2,5jt',2500000,1,2500000,NULL,NULL,NULL);
/*!40000 ALTER TABLE `tbl_penyesuaian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_status`
--

DROP TABLE IF EXISTS `tbl_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_status` (
  `id_status` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`id_status`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_status`
--

LOCK TABLES `tbl_status` WRITE;
/*!40000 ALTER TABLE `tbl_status` DISABLE KEYS */;
INSERT INTO `tbl_status` VALUES (1,'Penerimaan'),(2,'Pengeluaran'),(3,'Investasi Masuk'),(4,'Investasi Keluar'),(5,'Normal');
/*!40000 ALTER TABLE `tbl_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_transaksi`
--

DROP TABLE IF EXISTS `tbl_transaksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_transaksi` (
  `id_transaksi` int(5) unsigned NOT NULL AUTO_INCREMENT,
  `kwitansi` varchar(4) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `ketjurnal` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_transaksi`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_transaksi`
--

LOCK TABLES `tbl_transaksi` WRITE;
/*!40000 ALTER TABLE `tbl_transaksi` DISABLE KEYS */;
INSERT INTO `tbl_transaksi` VALUES (2,'0001','2025-12-01','Tuan Najwan menyetorkan modal berupa uang tunai sebesar 30.000.000, perlengkapan kantor 3.000.000 dan peralatan kantor 35.000.000','Setoran modal pemilik',NULL,NULL,NULL),(3,'0002','2025-12-02','Membayar sewa gedung untuk 6 bulan sebesar Rp15.000.000.','Sewa gedung dibayar dimuka',NULL,NULL,NULL),(4,'0003','2025-12-03','Membeli peralatan kantor secara kredit dari Toko Sempurna sebesar Rp 5.000.000.','Beli peralatan kantor secara kredit',NULL,NULL,NULL),(5,'0004','2025-12-03','Menerima uang tunai dari klien sebagai uang muka jasa yang akan diberikan oleh Perusahaan AKN-IPB sebesar Rp 2.000.000.','Pendapatan diterima dimuka',NULL,NULL,NULL),(6,'0005','2025-12-05','Membayar premi asuransi untuk kekayaan dan kecelakaan untuk 1 tahun sebesar Rp 4.200.000.','Premi asuransi',NULL,NULL,NULL),(7,'0006','2025-12-07','Membayar iklan untuk sebuah surat kabar Radar Bogor sebesar Rp 300.000.','Beban iklan',NULL,NULL,NULL),(8,'0007','2025-12-08','Membayar utang kepada Toko Makmur sebesar Rp 2.500.000','Membayar utang tanggal 3 desember 2025',NULL,NULL,NULL),(9,'0008','2025-12-10','Dilakukan jasa konsultasi untuk klien yang pembayaran jasanya akan dilakukan kemudian sebesar Rp 5.800.000. (Piutang Jasa)','Piutang jasa',NULL,NULL,NULL),(10,'0009','2025-12-15','Membayar gaji receptionis untuk setengah bulan pertama sebesar Rp 1.250.000.','Membayar gaji karyawan',NULL,NULL,NULL),(11,'0010','2025-12-16','Menerima pembayaran dari klien atas jasa yang telah diberikan pada 10 Desember sebesar Rp 5.800.000.','Menerima pembayaran piutang jasa',NULL,NULL,NULL),(12,'0011','2025-12-17','Dilakukan jasa konsultasi untuk klien yang pembayaran jasanya akan dilakukan kemudian sebesar Rp. 19.400.000.','Piutang jasa',NULL,NULL,NULL),(13,'0012','2025-12-19','Membeli perlengkapan kantor secara tunai sebesar Rp1.200.000.','Membeli perlengkapan kantor',NULL,NULL,NULL),(14,'0013','2025-12-20','Membayar rekening telepon bulan Desember sebesar Rp350.000.','Bayar beban telepon',NULL,NULL,NULL),(15,'0014','2025-12-20','Membayar rekening listrik bulan Desember sebesar Rp170.000.','Bayar beban listrik',NULL,NULL,NULL),(16,'0015','2025-12-24','Mencatat penerimaan kas dari klien atas tagihan jasa yang telah diberikan pada 17 Desember sebesar Rp8.000.000.','Menerima pembayaran piutang jasa',NULL,NULL,NULL),(17,'0016','2025-12-30','Membayar gaji resepsionis setengah bulan kedua sebesar Rp 1.250.000.','Membayar gaji karyawan',NULL,NULL,NULL),(18,'0017','2025-12-30','Mencatat penerimaan kas dari klien atas tagihan jasa yang telah diberikan 17 Desember sebesar Rp 11.400.000.','Menerima pembayaran piutang jasa',NULL,NULL,NULL),(19,'0018','2025-12-30','Dilakukan jasa konsultasi untuk klien yang pembayaran jasanya akan dilakukan kemudian sebesar Rp 3.000.000. (Piutang jasa)','Piutang jasa',NULL,NULL,NULL),(20,'0019','2025-12-30','Tuan Najwan mengambil uang kas dari perusahaan untuk keperluan pribadi sebesar Rp 1.200.000.','Penarikan prive',NULL,NULL,NULL);
/*!40000 ALTER TABLE `tbl_transaksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_user`
--

DROP TABLE IF EXISTS `tbl_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_user` (
  `id_user` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(20) NOT NULL DEFAULT 'admin',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_user`
--

LOCK TABLES `tbl_user` WRITE;
/*!40000 ALTER TABLE `tbl_user` DISABLE KEYS */;
INSERT INTO `tbl_user` VALUES (1,'Ginar Nurasih Afrida','admin','$2y$10$S.DjWq9SG7CroVmbNRj/NOid9/ckJR5yJw1cy0Z3usoHdJqN9nIPm','admin','2026-12-03 15:27:45','2026-12-03 18:26:31');
/*!40000 ALTER TABLE `tbl_user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-04  3:38:56
