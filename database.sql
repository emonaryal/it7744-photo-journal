-- Photo Journal application export
-- Import into a separate empty utf8mb4 database.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2026_11_30_134717_add_username_and_is_admin_to_users_table', '2');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2026_11_30_144808_create_posts_table', '3');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2026_12_01_185900_create_personal_access_tokens_table', '4');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2026_12_01_190000_add_publishing_support', '4');

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pending_file_deletions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pending_file_deletions_path_unique` (`path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `filter` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `submission_key` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `submission_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_user_id_submission_key_unique` (`user_id`,`submission_key`),
  KEY `posts_created_at_index` (`created_at`),
  KEY `posts_user_id_created_at_index` (`user_id`,`created_at`),
  CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('1', '2', 'Sample post 01 by demo_author_one', 'Sunt facere explicabo in consequatur deserunt dicta minima et. Pariatur mollitia non unde quisquam. Accusamus ab quisquam consequuntur itaque rem.\n\nTemporibus voluptas corrupti qui soluta rerum cum non doloribus. Sed deleniti error voluptatem ipsum nulla repellat suscipit. Maxime asperiores nihil est reiciendis ullam et doloribus. Veniam voluptatem accusantium eum hic est.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('2', '2', 'Sample post 02 by demo_author_one', 'Nihil est adipisci nulla minus vero laboriosam. Eos dolor impedit qui quaerat. Minus architecto sed aperiam culpa dolor molestiae consequuntur.\n\nMaxime quia molestias et ut deleniti voluptatem. Vitae provident magni quae non veniam et. Deleniti qui inventore dignissimos enim facere doloribus iste. Asperiores vitae quisquam velit ratione.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('3', '2', 'Sample post 03 by demo_author_one', 'Vel aspernatur architecto rem cumque aliquid aut pariatur. Ab iusto impedit occaecati molestias voluptas deleniti odio.\n\nArchitecto labore aspernatur non debitis aperiam aut. Dolor nulla sed omnis est. Est omnis sint quo. Nam voluptatem quod nobis sequi expedita dolore.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('4', '2', 'Sample post 04 by demo_author_one', 'Rerum impedit laudantium corporis animi ut. Sit harum impedit assumenda sit. Ducimus provident non autem maiores asperiores quos vitae rerum.\n\nAut voluptas aspernatur libero officiis voluptatem. Officia quibusdam eum hic ipsum error qui. Laborum nostrum illo deserunt distinctio.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('5', '2', 'Sample post 05 by demo_author_one', 'Architecto doloremque fugit quae ad consequuntur. Ipsum saepe et repellendus. Possimus sed temporibus omnis est inventore aut dolorem. Laboriosam laborum cum at deserunt qui. Minus veritatis qui quisquam quod et a.\n\nError eaque voluptatem quo culpa. Inventore voluptas iusto praesentium. Dolorum necessitatibus quo qui dolorem cumque et pariatur voluptas.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('6', '2', 'Sample post 06 by demo_author_one', 'Inventore iure reiciendis architecto qui. Est ab numquam ut animi quae. Earum dolorem molestias dolorem non ut. Quidem ipsam eum recusandae quasi.\n\nEligendi dolores fugit cupiditate neque distinctio accusamus. Nemo harum excepturi tempore minima repudiandae. Laboriosam quibusdam neque ut expedita. Rerum vel id facere laudantium similique quam. Numquam fuga voluptatum totam hic suscipit.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('7', '2', 'Sample post 07 by demo_author_one', 'Rem reiciendis vel quia impedit dolorem qui rerum et. Aut nulla rem nihil sint velit non nemo. Eligendi deleniti placeat neque ea et.\n\nSed earum amet velit autem aliquam. Nam nihil molestiae eos rerum eum excepturi qui.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('8', '2', 'Sample post 08 by demo_author_one', 'Deleniti pariatur est veniam voluptatem. Atque voluptates praesentium earum aut.\n\nQuis voluptatem et nemo illum necessitatibus aut excepturi. Voluptas ratione aliquid enim eum temporibus error. Libero eaque ipsam molestiae eos laborum cum voluptas. Molestias expedita ea omnis ut eius.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('9', '3', 'Sample post 01 by demo_author_two', 'Et et adipisci rerum pariatur. Enim voluptatibus quia earum veniam repudiandae id. Consequatur rerum laborum soluta at rerum quo voluptatem cum. Accusamus nihil quidem architecto. Dignissimos commodi incidunt illo.\n\nNihil voluptas sit in quia fugiat quo. Nihil assumenda natus rerum sint perferendis. Vel perspiciatis asperiores et in.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('10', '3', 'Sample post 02 by demo_author_two', 'Exercitationem odio blanditiis aperiam nulla. Nihil totam sed nihil quisquam. Tempore qui vero et culpa et. Voluptate dolores officia recusandae fugiat. Incidunt aut pariatur est rerum deserunt pariatur voluptas enim.\n\nAt natus et fuga ut sunt commodi suscipit. Praesentium cum unde dolor eius cum possimus aut. Adipisci sed aut voluptatem illo.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('11', '3', 'Sample post 03 by demo_author_two', 'Dicta quam cum vel possimus ullam quaerat cumque. Odit sapiente fugit laboriosam quaerat. Deserunt tenetur dolorem earum consequatur aliquam dolores consequuntur autem.\n\nSoluta officia reiciendis rem. Nihil est veritatis suscipit eos soluta neque ab. Aut explicabo quasi ut vero cupiditate consequatur amet. Sed sed fugiat rerum quasi aperiam et dolor. Sint reiciendis velit itaque dolore.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('12', '3', 'Sample post 04 by demo_author_two', 'Ut rerum laudantium sed nulla quas. Omnis officiis inventore eos eos impedit quas. Repellat ea architecto itaque ex velit in corporis. Distinctio culpa similique corporis. Saepe quis rerum sunt exercitationem doloremque reiciendis provident.\n\nEst qui consequatur quisquam. Dolores pariatur reiciendis iste dolor blanditiis exercitationem. Id animi aut numquam rerum autem. Possimus iusto et maxime ea asperiores omnis at. Harum id qui in cupiditate cum ipsum.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('13', '3', 'Sample post 05 by demo_author_two', 'Omnis velit fugit sapiente ipsum mollitia doloribus dolores quia. Nam sit eius expedita aperiam sed illum. Consequatur nam incidunt totam est.\n\nAspernatur aliquam pariatur non molestias numquam. Qui et et distinctio in et aut.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('14', '3', 'Sample post 06 by demo_author_two', 'Aperiam blanditiis mollitia vel sit. Quasi cumque quia autem expedita. Laudantium aspernatur ipsa alias optio et. Non quae quisquam praesentium ipsa. Non atque aut velit aut.\n\nMollitia nesciunt quidem minus quas amet tempore nisi. Non reiciendis accusamus consequuntur voluptas vero eum excepturi aliquid. Placeat quibusdam est et similique enim. Excepturi eum et esse repellendus ipsum maiores. Consectetur est nam omnis voluptatibus.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('15', '3', 'Sample post 07 by demo_author_two', 'Rem necessitatibus veritatis quo autem ut minus nostrum repellat. Ut qui excepturi quia illo est.\n\nAmet ipsa nisi alias praesentium. Omnis fuga deleniti consequatur et voluptatem harum. Aspernatur sed inventore dicta vel.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('16', '3', 'Sample post 08 by demo_author_two', 'Quos labore et autem doloribus tempore nesciunt ullam ullam. Eligendi voluptates totam accusantium est sunt. Rerum quae eum placeat voluptatem distinctio et consectetur error. Optio assumenda ab eos. Error error placeat molestias eos debitis impedit delectus.\n\nSoluta sed tenetur quia nisi incidunt. Corporis soluta est aliquam. Quos qui unde consequuntur ipsum sit qui. Maxime unde dolore et atque necessitatibus.', NULL, 'none', '2026-11-30 15:03:20', '2026-11-30 15:03:20', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('17', '1', 'My first Photo Journal post._Test', 'Today, I captured a peaceful moment during my walk around Auckland. I look forward to sharing more photos and everyday memories in my Photo Journal.', NULL, 'none', '2026-12-01 01:34:36', '2026-12-01 01:56:09', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('19', '1', 'A peaceful Auckland moment.', 'A favourite moment from my walk around Auckland.', 'posts/fCjJQxUx7QFjnhFJZUj5appD1tOggd7vHB45tWu9.png', 'none', '2026-12-01 02:23:33', '2026-12-01 02:42:33', NULL, NULL);
INSERT INTO `posts` (`id`, `user_id`, `title`, `body`, `image`, `filter`, `created_at`, `updated_at`, `submission_key`, `submission_hash`) VALUES ('20', '1', 'Asynchronous upload test', 'Testing photo publishing without reloading the dashboard.', 'posts/RsWvoH3lPuixu1370sdQ8EN3HLGSEzD3T3rBRvXc.png', 'sepia', '2026-12-01 12:46:10', '2026-12-01 12:46:10', '56d5e9a7-c36c-4c16-81a1-0bb20a63669f', '87ea21d0af3f277ebaa160acead5072ddaf5ce0f3b973aa0b64d561773595731');

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `is_admin`) VALUES ('1', 'emon_test', 'emon_test@example.com', NULL, '$2y$12$sA7x8Kcbu/PNOGylFRAmFu288lKlo2lQzSeFhJk9hwTznLs7Cwhpi', NULL, '2026-11-30 14:39:50', '2026-11-30 14:39:50', 'emon_test', '0');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `is_admin`) VALUES ('2', 'Demo Author One', 'author.one@example.com', '2026-11-30 15:03:19', '$2y$12$X9UuNUnH3jxTCK1e0QOpjuPQktZV6/HRfMTgduuU0CNpxGcL/wLPW', NULL, '2026-11-30 15:03:20', '2026-11-30 15:03:20', 'demo_author_one', '0');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `is_admin`) VALUES ('3', 'Demo Author Two', 'author.two@example.com', '2026-11-30 15:03:20', '$2y$12$X9UuNUnH3jxTCK1e0QOpjuPQktZV6/HRfMTgduuU0CNpxGcL/wLPW', NULL, '2026-11-30 15:03:20', '2026-11-30 15:03:20', 'demo_author_two', '0');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `is_admin`) VALUES ('4', 'Administrator', 'admin@photojournal.test', '2026-12-01 02:46:02', '$2y$12$8AQyRBS1g5XfDzrYEX.VVezeVK9EModgkW2EeYfX1GsOk1HN9RaZ.', NULL, '2026-12-01 02:46:02', '2026-12-01 02:46:02', 'admin', '1');

SET FOREIGN_KEY_CHECKS=1;
