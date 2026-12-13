-- MySQL dump 10.13  Distrib 9.7.0, for Linux (x86_64)
--
-- Host: localhost    Database: online_library
-- ------------------------------------------------------
-- Server version	9.7.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `book_orders`
--

DROP TABLE IF EXISTS `book_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `book_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `book_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `due_date` datetime DEFAULT NULL,
  `returned_at` datetime DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dipinjam',
  `fine_amount` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `book_orders_order_code_unique` (`order_code`),
  KEY `book_orders_book_id_foreign` (`book_id`),
  CONSTRAINT `book_orders_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `book_orders`
--

LOCK TABLES `book_orders` WRITE;
/*!40000 ALTER TABLE `book_orders` DISABLE KEYS */;
INSERT INTO `book_orders` VALUES (2,2,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-JV5STQCJ-1792257583',NULL,NULL,'dipinjam',0,'2026-10-17 17:19:43','2026-10-17 17:19:43'),(3,6,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-SON9WCD0-1792259501',NULL,NULL,'dipinjam',0,'2026-10-17 17:51:41','2026-10-17 17:51:41'),(4,5,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-TC0BFNRE-1794239960',NULL,NULL,'dipinjam',0,'2026-11-09 15:59:20','2026-11-09 15:59:20'),(5,6,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-W5HAWNW8-1794240220',NULL,NULL,'dipinjam',0,'2026-11-09 16:03:40','2026-11-09 16:03:40'),(6,6,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-ZW16JITP-1794243327',NULL,NULL,'dipinjam',0,'2026-11-09 16:55:27','2026-11-09 16:55:27'),(7,6,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-SUAE5A9X-1794243660',NULL,NULL,'dipinjam',0,'2026-11-09 17:01:00','2026-11-09 17:01:00'),(8,5,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-0OANCDXJ-1795493407',NULL,'2026-11-24 05:38:14','dikembalikan',0,'2026-11-24 04:10:07','2026-11-24 05:38:14'),(9,8,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-AAP2JBZI-1795508409','2026-12-01 08:20:09',NULL,'dipinjam',0,'2026-11-24 08:20:09','2026-11-24 08:20:09'),(10,8,'iman muzamir','082283249890','imanmuzamir8@gmail.com','LIB-1EYG5FL3-1795509224','2026-12-01 08:33:44',NULL,'dipinjam',0,'2026-11-24 08:33:44','2026-11-24 08:33:44');
/*!40000 ALTER TABLE `book_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `books` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_pdf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `stock` int NOT NULL DEFAULT '10',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `books_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `books`
--

LOCK TABLES `books` WRITE;
/*!40000 ALTER TABLE `books` DISABLE KEYS */;
INSERT INTO `books` VALUES (2,1,'Gadis Kretek','gadis-kretek','Ratih Kumala','https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=500&auto=format&fit=crop',NULL,'Kisah sejarah dan percintaan latar industri kretek Indonesia.',10,'2026-10-10 15:41:52','2026-10-10 15:41:52'),(3,3,'The Secret: Suster Ngesot Urban Legend','ghghg-1792258430','DEMAS GARIN & TALITHA TAN','covers/VzeyxupMeXXswpmPmvbA2GYxyp7xroX8pssrVjV3.jpg','pdfs/eTmiHooWo0j2g1IjhXhRwp8U0P7XQ9OecgHVkALF.pdf','Film ini menceritakan kisah seorang gadis bernama Kanaya (Nagita Slavina) yang baru saja pulang dari studinya di Melbourne, Australia. Sepulangnya dari sana, Kanaya dikejutkan dengan ayahnya (Roy Marten) yang menikahi dengan wanita yang usianya sama dengan dirinya, Sofie (Tyas Mirasih). Hal ini membuat Kanaya memutuskan untuk meninggalkan rumah dan di perjalanannya tersebut, Kanaya mengalami kecelakaan yang membuat dirinya harus dirawat di rumah sakit yang agak seram. Dari situlah Kanaya mulai diteror oleh Suster Ngesot. Dengan terjadinya konflik keluarga yang dialaminya serta teror Suster Ngesot membuatkan Kanaya mulai depresi.',10,'2026-10-17 17:33:50','2026-11-24 07:35:44'),(4,4,'Morfologi Bahasa Indonesia','jhhjjjj-1792258646','Jusrin Efendi Pohan','covers/POXQ6cKgrVqxzZHwDAENsQGbtzwkKS7DCkv2YrOt.jpg','pdfs/MpIMkDoecE3ctcAdhk0T16zJYnGSFN64nYGjTviT.pdf','Buku Morfologi Bahasa Indonesia | Buku ini terdiri dari beberapa bab. Bab pertama membahas tentang bahasa dan filsafat, bab dua membahas tentang terminologi dan konsep dasar morfologi, bab tiga membahas tentang proses morfologis, bab empat membahas tentang proses afiksasi, dan bab lima membahas tentang proses pengulangan (reduplikasi). Bab enam membahas tentang proses pemajemukan (komposisi), bab tujuh membahas tentang pengelompokan jenis kata, bab delapan membahas tentang infleksi dan derivasi, dan bab sembilan membahas tentang proses gramatikal dan proses bukan gramatikal Semua ahli filsafat menyetujui bahwa ada hubungan yang erat antara filsafat dan bahasa yang berhubungan dengan peran filsafat untuk menganalisis konsep-konsep. Konsep-konsep yang di analisis filsafat berbentuk istilah-istilah bahasa secara fundamental, seperti filsuf harus memahami makna apa itu bahasa? Bagaimana proses mengeluarkan bahasa? Apakah bahasa sama dengan bunyi-bunyi? Dalam hal ini, filsafatlah yang menjelaskan sesuai ontologi, epistemologi, dan aksiologi bahasa itu sendiri. Perdebatan-perdebatan antara filsuf mulai zaman Yunani Kuno hingga abad ke 20, bahasa terus dikaji sesuai dengan paradigma filsufnya. Paham naturalis ini mendapat penentangan dari paham Thesis yang berpendapat bahwa bahasa bersifat konvensi (nomos). Bahasa diperoleh dari hasil-hasil tradisi, kebiasaan berupa tacit agreement (persetujuan diam). Bahasa bukan pemberian Tuhan, melainkan bersifat konvensional. Pendapat ini diwakili oleh Hermoganes dalam Dialog Pluto (Kaelan, 1998:29). Bahasa adalah sistem tanda lingual yang merupakan paduan yang saling mensyaratkan antara aspek „bentuk‟ (signifiant) dan aspek „yang ditandai, arti‟ (signifie) (Verhaar, 1996:3). Pandangan itu mengimplikasikan bahwa analisis bahasa, khususnya morfologi selalu didasarkan atas kesepadanan (korespondensi) sistematis antara ciri bentuk dengan ciri arti yang terdapat pada bahasa, termasuk bahasa Indonesia. Secara etimologi morfologi (morphology) berasal dari bahasa Yunani ‗morph‘ yang berarti bentuk, maka morfologi adalah ilmu yang mempelajari bentuk-bentuk kata (Arronof dan Kirsten, 2002:10; Aristhopanes dan Mark Twain, 2013:37). Morfologi merupakan salah satu cabang linguistik yang bersifat interdefendensial dengan cabang ilmu linguistik lainnya. Adapun cabang-cabang linguistik dapat diakumulasikan beberapa bidang, seperti sintaksis, morfologi, fonologi, semantik, dan pragmatik. Buku Morfologi Bahasa Indonesia ini diterbitkan oleh Penerbit Buku Pendidikan Deepublish.',10,'2026-10-17 17:37:26','2026-11-24 07:29:38'),(5,1,'Seporsi Mie Ayam Sebelum Mati','aaaaaa-1792258974','Brian Khrisna','covers/1M9u4ysMyXWJ5lCBElqx2I6VyDy7F4pWBylJmjnN.jpg','pdfs/XZwj4QUCBtz04cYFbEngtZOM4w55Ig5JV0yqksJw.pdf','Ale, seorang lelaki berusia 37 tahun yang didiagnosa mengidap depresi akut ingin mengakhiri hidupnya. Ale merasa tak pernah bisa memilih sesuatu atas kehendaknya sendiri. Namun sebelum mati, ia ingin makan seporsi mie ayam terakhirnya, setidaknya itu adalah keputusan yang ia ambil atas kehendaknya sendiri. Blurb: Seperti malam-malam lain, aku pulang selepas lembur. Orang-orang di kantor yang sudah menikah, mereka akan pulang ke keluarganya masing-masing. Sementara aku yang tidak punya siapa-siapa ini, sekarang masih duduk sendirian di parkiran mobil yang sudah lengang, bersama sebotol bir, rokok murah, dan sepotong kue ulang tahunku sendiri yang kubeli dari toko manisan dekat kantor.\r\n\r\nAku takut kalau ternyata selama ini aku tidak pernah berhasil menjalani hidup seperti sebagaimana seharusnya. Di kepalaku sekarang, pertanyaan ini semakin lama semakin membesar. “Pantaskah hidup ini kulanjutkan?”\r\n\r\nAku berdiri menatap ke langit malam. Kini tekadku sudah bulat. Aku akan bunuh diri 24 jam dari sekarang.',10,'2026-10-17 17:42:54','2026-11-24 07:14:04'),(6,1,'Bolehkah Ibu Merindukan Dirinya Sendiri?','iman-ganteng-1792259265','Rachel Eliana Ahmed','covers/iCgli6Ur0pW8ac9nQOBDqGnooRmN6xBMqAHNwTCa.webp','pdfs/tg2syZg0YetCtOqIFwXG72JV2qxKaxxj8El7PF1U.pdf','Pernahkah seorang ibu begitu sibuk mencintai keluarganya hingga perlahan-lahan melupakan dirinya sendiri? Aliya pernah mengira bahwa menjadi istri yang baik dan ibu yang penuh kasih berarti memberikan seluruh hidupnya untuk orang-orang yang dicintainya. Di tengah perannya sebagai istri dan ibu, mimpi-mimpi yang dahulu pernah ia genggam mulai memudar, persahabatan nyaris terabaikan, dan sosok perempuan yang pernah ia kenal dalam dirinya terasa semakin jauh. Tanpa disadari, Aliya mulai menghadapi pertanyaan yang sulit ia akui: jika ia begitu pandai menjaga kebahagiaan keluarganya, siapa yang menjaga kebahagiaannya sendiri?\r\n\r\n\r\nMelalui perjalanan yang penuh air mata, Aliya belajar bahwa mencintai keluarga tidak seharusnya membuat seseorang kehilangan jati dirinya. Bolehkah Ibu Merindukan Dirinya Sendiri? karya Rachel Eliana Ahmed adalah kisah reflektif tentang perempuan yang berusaha menemukan kembali dirinya di tengah hiruk-pikuk menjadi orang tua. Sebuah pengingat bahwa seorang ibu boleh merasa lelah, boleh memiliki keinginan sendiri, dan tetap berhak tumbuh sebagai individu. Sebab, di balik cinta yang begitu besar untuk keluarga, ada seorang perempuan yang juga layak didengar, dipahami, dan dicintai termasuk oleh dirinya sendiri.',9,'2026-10-17 17:47:45','2026-11-24 07:07:41'),(7,2,'Sains dan Teknologi','sains-dan-teknologi-1795505082','Dr.Ir.A.Muhammad Syafar., A.Md., S.T., M.T., IPM │ Dr.H.Muhammad Anshar., S.Pt., M.Si │ Sjamsiah., S.Si., M.Si., Ph.D │ Dr.Ar.Ir.Zulkarnain.As., S.T., M.T., IAI',NULL,NULL,'Buku “Sains dan Teknologi” merupakan karya yang menyajikan ulasan komprehensif mengenai integrasi ilmu pengetahuan murni dan terapan di era digital. Buku ini merangkum berbagai disiplin ilmu mulai dari inovasi pembelajaran virtual, strategi perencanaan desa berbasis teknologi, hingga kajian mendalam dalam bidang kimia analitik, biofisika, dan fisika zat padat. Selain aspek teknis, buku ini juga menyoroti keunikan arsitektur Nusantara serta pentingnya pengelolaan ekologi dan lingkungan demi keberlanjutan sumber daya alam. Dengan pendekatan yang holistik, karya ini hadir sebagai referensi penting bagi mahasiswa dan praktisi untuk memahami bagaimana perkembangan teknologi informasi dan prinsip ilmiah dapat diimplementasikan secara selaras guna menghadapi tantangan global dan meningkatkan kesejahteraan masyarakat.',10,'2026-11-24 07:24:42','2026-11-24 07:24:42'),(8,2,'Kalkulus','kalkulus-1795506463','Eureka Media Aksara','covers/AqGXkGbcY3EcI1iDZEBpyk5WjMlS9PWLaf2wcAC4.jpg',NULL,'Matematika adalah ilmu yang mempelajari tentang alam semesta. Matematika memiliki cabang ilmu, salah satunya adalah Kalkulus, kalkulus lanjut (BAB 1) membahas tentang struktur bilangan, dimana bab ini menjelaskan tentang bilangan komplek dan turunannya (BAB 2) fungsi analitis, pada bab ini menjelaskan tentang fungsi dan keter kaitannya dengan fungsi-fungsi lain secara analitis (BAB 3) transformasi elementer, pada bab ini menjelaskan tentang bilangan berpakat (BAB 4) Teori integrasi chuchy, pada bab ini diarahkan tentang bagaimana integral garis dan (BAB 5) Deret tak terhingga, pada bab ini dijelaskan bagaimana cara menghitung dan memahami deret tak terhingga. Kesimpulan: Dengan membaca buku ini Akan menambah pengetahuan, logika dan wawasan keilmuan dalam bidang statistic dasar. Para pembaca dapat menambah kesempurnaan buku ajar dengan memberikan konsep real dalam proses pembelajaran di dalam kelas maupun di kehidupan sehari-hari.',8,'2026-11-24 07:47:43','2026-11-24 08:33:44');
/*!40000 ALTER TABLE `books` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Fiksi','fiksi','2026-10-10 15:41:23','2026-10-10 15:41:23'),(2,'Sains','sains','2026-10-17 17:14:45','2026-10-17 17:14:45'),(3,'Horror','horror','2026-10-17 17:14:45','2026-10-17 17:14:45'),(4,'Bahasa','bahasa','2026-10-17 17:14:45','2026-10-17 17:14:45');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2019_12_14_000001_create_personal_access_tokens_table',1),(2,'2026_09_26_172205_create_categories_table',1),(3,'2026_09_26_172220_create_books_table',1),(4,'2026_10_10_150723_create_users_table',1),(5,'2026_10_17_150425_create_book_orders_table',2),(6,'2026_10_17_152436_add_stock_to_books_table',3),(7,'2026_10_17_172743_add_file_columns_to_books_table',4),(8,'2026_11_24_043929_add_return_and_fine_to_book_orders_table',5),(9,'2026_11_24_050116_add_return_and_fine_to_book_orders_table',6);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'iman muzamir','imanmuzamir8@gmail.com',NULL,'$2y$12$bUU2V3CV3H7DGitK5v5lGO9V21t2fgEVwsU81AOCzlJCDMhU4AdGa','admin','vba6jPdOeDS78bsSG5lNmgBZBM0v1mRBgq1bEy8hcqDxa7hHatByODfUSGjm','2026-10-10 16:36:30','2026-10-10 17:01:09'),(2,'user','user123@gmail.com',NULL,'$2y$12$J.jvg/orw7jmCghpkKvqWu/t.3TX/ofmcpsZlHCHe9IoxQs4onD0.','user',NULL,'2026-10-17 14:54:44','2026-10-17 14:54:44');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-27 15:44:57
