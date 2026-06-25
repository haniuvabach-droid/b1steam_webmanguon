-- ============================================================
--  B1sTeam WebMaNguon V4 — Database Schema
--  Phát Triển Bởi: Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";
SET NAMES utf8mb4;

-- ============================================================
--  TABLE: users (V4 - extended)
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `user_id`       INT(11) NOT NULL AUTO_INCREMENT,
  `hovaten`       VARCHAR(255) NOT NULL,
  `username`      VARCHAR(64) NOT NULL,
  `password`      VARCHAR(255) NOT NULL COMMENT 'Argon2id',
  `email`         VARCHAR(255) DEFAULT NULL,
  `banned`        TINYINT(1) NOT NULL DEFAULT 0,
  `ban_reason`    TEXT DEFAULT NULL,
  `rank`          VARCHAR(64) NOT NULL DEFAULT 'members',
  `ip`            VARCHAR(64) NOT NULL DEFAULT '',
  `ip_history`    JSON DEFAULT NULL,
  `ngaythamgia`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  `sodu`          BIGINT NOT NULL DEFAULT 0 COMMENT 'balance VND',
  `tongtieu`      BIGINT NOT NULL DEFAULT 0,
  `tongnap`       BIGINT NOT NULL DEFAULT 0,
  `hoahong`       BIGINT NOT NULL DEFAULT 0,
  `ruby`          INT NOT NULL DEFAULT 0 COMMENT 'exp points',
  `avatar`        VARCHAR(255) NOT NULL DEFAULT 'avatar-default.jpg',
  `anhbia`        VARCHAR(255) DEFAULT NULL,
  `tieusu`        TEXT DEFAULT NULL,
  `level`         VARCHAR(32) NOT NULL DEFAULT '1',
  `exp`           INT NOT NULL DEFAULT 0,
  `dohot`         INT NOT NULL DEFAULT 0,
  `invite`        VARCHAR(64) DEFAULT NULL,
  `invite_count`  INT NOT NULL DEFAULT 0,
  `verify`        TINYINT(1) NOT NULL DEFAULT 0,
  `email_verified`TINYINT(1) NOT NULL DEFAULT 0,
  `danhhieu`      VARCHAR(64) DEFAULT NULL,
  `cookie`        VARCHAR(128) DEFAULT NULL,
  `gender`        VARCHAR(32) NOT NULL DEFAULT 'Bảo Mật',
  `two_fa`        TINYINT(1) NOT NULL DEFAULT 0,
  `two_fa_secret` VARCHAR(128) DEFAULT NULL,
  `pqc_pk`        TEXT DEFAULT NULL COMMENT 'ML-KEM public key',
  `login_count`   INT NOT NULL DEFAULT 0,
  `last_login`    DATETIME DEFAULT NULL,
  `last_login_ip` VARCHAR(64) DEFAULT NULL,
  `meta`          JSON DEFAULT NULL,
  `created_at`    DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_username` (`username`),
  UNIQUE KEY `uq_email` (`email`),
  KEY `idx_rank` (`rank`),
  KEY `idx_banned` (`banned`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_settings (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_settings` (
  `id`                INT(11) NOT NULL AUTO_INCREMENT,
  `name-site`         VARCHAR(255) DEFAULT 'B1sTeam WebMaNguon',
  `author`            VARCHAR(255) DEFAULT 'B1sTeam',
  `description`       TEXT DEFAULT NULL,
  `keywords`          TEXT DEFAULT NULL,
  `title`             VARCHAR(255) DEFAULT 'B1sTeam - Kho Mã Nguồn',
  `logo`              VARCHAR(512) DEFAULT '/public/src/vtd/img/logo.png',
  `favicon`           VARCHAR(512) DEFAULT '/public/src/vtd/img/favicon.png',
  `og:image`          VARCHAR(512) DEFAULT '',
  `footer`            TEXT DEFAULT NULL,
  `boxchat`           VARCHAR(512) DEFAULT '#',
  `key-geetest`       VARCHAR(255) DEFAULT '',
  `cf-turnstile-key`  VARCHAR(255) DEFAULT '' COMMENT 'Cloudflare Turnstile site key',
  `cf-turnstile-secret` VARCHAR(255) DEFAULT '' COMMENT 'Cloudflare Turnstile secret',
  `loader`            TINYINT(1) DEFAULT 1,
  `landing`           TINYINT(1) DEFAULT 1,
  `is-modal`          TINYINT(1) DEFAULT 0,
  `modal-content`     TEXT DEFAULT NULL,
  `bao-tri`           TINYINT(1) DEFAULT 0,
  `maintenance-msg`   TEXT DEFAULT NULL,
  `admin-page`        TINYINT(1) DEFAULT 0,
  `skin-theme`        VARCHAR(64) DEFAULT 'dark',
  `footer-lite`       TINYINT(1) DEFAULT 0,
  `cache`             VARCHAR(32) DEFAULT '7.6',
  `anti-spam`         TINYINT(1) DEFAULT 0,
  `backupdb`          TINYINT(1) DEFAULT 0,
  `deploy-date`       DATE DEFAULT NULL,
  `black-ip`          TEXT DEFAULT NULL,
  `rate-limit`        TINYINT(1) DEFAULT 1,
  `ddos-protect`      TINYINT(1) DEFAULT 1,
  `pqc-enabled`       TINYINT(1) DEFAULT 1,
  `version`           VARCHAR(16) DEFAULT '4.0.0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default settings row
INSERT IGNORE INTO `ws_settings` (`id`,`name-site`,`title`,`description`,`version`,`deploy-date`)
VALUES (1,'B1sTeam WebMaNguon','B1sTeam - Kho Mã Nguồn','Nền tảng chia sẻ mã nguồn chất lượng cao','4.0.0',CURDATE());

-- ============================================================
--  TABLE: ws_products (V4 - extended)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_products` (
  `id`            INT(11) NOT NULL AUTO_INCREMENT,
  `taikhoan`      VARCHAR(64) NOT NULL,
  `tieude`        VARCHAR(512) NOT NULL,
  `slug`          VARCHAR(512) NOT NULL,
  `noidung`       LONGTEXT DEFAULT NULL,
  `hinhthunho`    VARCHAR(512) DEFAULT NULL,
  `giatien`       BIGINT NOT NULL DEFAULT 0 COMMENT '0 = free',
  `phanloai`      ENUM('manguon-website','manguon-phanmem','manguon-khac') NOT NULL DEFAULT 'manguon-khac',
  `xetduyet`      TINYINT(1) NOT NULL DEFAULT 0,
  `luotxem`       INT NOT NULL DEFAULT 0,
  `luotthich`     INT NOT NULL DEFAULT 0,
  `luotmua`       INT NOT NULL DEFAULT 0,
  `version`       VARCHAR(64) DEFAULT NULL,
  `demo_url`      VARCHAR(512) DEFAULT NULL,
  `download_url`  TEXT DEFAULT NULL COMMENT 'Encrypted URL (PQC)',
  `tags`          VARCHAR(512) DEFAULT NULL,
  `ngaydang`      DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `pinned`        TINYINT(1) DEFAULT 0,
  `featured`      TINYINT(1) DEFAULT 0,
  `require_plan`  VARCHAR(64) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slug` (`slug`(191)),
  KEY `idx_taikhoan` (`taikhoan`),
  KEY `idx_phanloai` (`phanloai`),
  KEY `idx_xetduyet` (`xetduyet`),
  KEY `idx_ngaydang` (`ngaydang`),
  KEY `idx_luotxem`  (`luotxem`),
  KEY `idx_giatien`  (`giatien`),
  FULLTEXT KEY `ft_search` (`tieude`,`tags`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_comments (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_comments` (
  `comment_id`    INT(11) NOT NULL AUTO_INCREMENT,
  `user_username` VARCHAR(64) NOT NULL,
  `product_id`    INT(11) NOT NULL,
  `parent_id`     INT(11) DEFAULT NULL,
  `comment_text`  TEXT NOT NULL,
  `like_count`    INT NOT NULL DEFAULT 0,
  `is_edited`     TINYINT(1) DEFAULT 0,
  `is_pinned`     TINYINT(1) DEFAULT 0,
  `is_hidden`     TINYINT(1) DEFAULT 0,
  `created_at`    DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`comment_id`),
  KEY `idx_product` (`product_id`),
  KEY `idx_user`    (`user_username`),
  KEY `idx_parent`  (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_plans (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_plans` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `taikhoan`   VARCHAR(64) NOT NULL,
  `tengoi`     VARCHAR(64) NOT NULL,
  `price`      BIGINT NOT NULL DEFAULT 0,
  `expired`    DATETIME DEFAULT NULL,
  `auto_renew` TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_taikhoan` (`taikhoan`),
  KEY `idx_expired`  (`expired`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_history_products (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_history_products` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `taikhoan`    VARCHAR(64) NOT NULL,
  `product_id`  INT(11) NOT NULL,
  `price`       BIGINT NOT NULL DEFAULT 0,
  `method`      VARCHAR(64) DEFAULT 'balance',
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_taikhoan` (`taikhoan`),
  KEY `idx_product`  (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_payment (V4 - bank & card)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_payment` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `taikhoan`    VARCHAR(64) NOT NULL,
  `method`      ENUM('bank','card','giftcode','admin') NOT NULL DEFAULT 'bank',
  `amount`      BIGINT NOT NULL DEFAULT 0,
  `status`      ENUM('pending','success','failed','cancelled') NOT NULL DEFAULT 'pending',
  `ref_code`    VARCHAR(255) DEFAULT NULL,
  `note`        TEXT DEFAULT NULL,
  `meta`        JSON DEFAULT NULL,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_taikhoan` (`taikhoan`),
  KEY `idx_status`   (`status`),
  KEY `idx_created`  (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_bank (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_bank` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `nganhang`    VARCHAR(128) NOT NULL,
  `stk`         VARCHAR(64) NOT NULL,
  `tentk`       VARCHAR(128) NOT NULL,
  `qr-code`     VARCHAR(512) DEFAULT NULL,
  `is_primary`  TINYINT(1) DEFAULT 0,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_logs (V4 - activity)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_logs` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(64) DEFAULT NULL,
  `action`     VARCHAR(128) NOT NULL,
  `content`    TEXT DEFAULT NULL,
  `ip`         VARCHAR(64) DEFAULT NULL,
  `ua`         VARCHAR(512) DEFAULT NULL,
  `time`       DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_username` (`username`),
  KEY `idx_time`     (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_security_log (V4 - NEW)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_security_log` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `ip`          VARCHAR(64) NOT NULL,
  `identifier`  VARCHAR(255) DEFAULT NULL,
  `route`       VARCHAR(128) DEFAULT NULL,
  `reason`      VARCHAR(255) DEFAULT NULL,
  `user_agent`  VARCHAR(512) DEFAULT NULL,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ip`   (`ip`),
  KEY `idx_time` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_rate_limit (V4 - server-side tracking)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_rate_limit` (
  `id`           INT(11) NOT NULL AUTO_INCREMENT,
  `identifier`   VARCHAR(255) NOT NULL,
  `route`        VARCHAR(128) NOT NULL DEFAULT 'global',
  `hit_count`    INT NOT NULL DEFAULT 1,
  `window_start` DATETIME NOT NULL,
  `blocked_until`DATETIME DEFAULT NULL,
  `created_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ident_route` (`identifier`(191), `route`),
  KEY `idx_blocked` (`blocked_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_refresh_session (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_refresh_session` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `username`    VARCHAR(64) NOT NULL,
  `hash_data`   VARCHAR(255) NOT NULL,
  `device_info` VARCHAR(512) DEFAULT NULL,
  `ip`          VARCHAR(64) DEFAULT NULL,
  `create_at`   DATETIME DEFAULT CURRENT_TIMESTAMP,
  `expire_time` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`),
  KEY `idx_expire` (`expire_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_follower (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_follower` (
  `id`               INT(11) NOT NULL AUTO_INCREMENT,
  `follower_username`VARCHAR(64) NOT NULL,
  `followed_username`VARCHAR(64) NOT NULL,
  `created_at`       DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_follow` (`follower_username`,`followed_username`),
  KEY `idx_follower` (`follower_username`),
  KEY `idx_followed` (`followed_username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_notifications (V4 - NEW)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_notifications` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `username`    VARCHAR(64) NOT NULL,
  `type`        VARCHAR(64) NOT NULL COMMENT 'purchase,comment,follow,system,admin',
  `title`       VARCHAR(255) NOT NULL,
  `body`        TEXT DEFAULT NULL,
  `link`        VARCHAR(512) DEFAULT NULL,
  `icon`        VARCHAR(128) DEFAULT NULL,
  `is_read`     TINYINT(1) DEFAULT 0,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_username` (`username`),
  KEY `idx_read`     (`is_read`),
  KEY `idx_created`  (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_giftcode (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `giftcode` (
  `id`            INT(11) NOT NULL AUTO_INCREMENT,
  `giftcode`      VARCHAR(64) DEFAULT NULL,
  `title_giftcode`TEXT DEFAULT NULL,
  `count_uses`    INT NOT NULL DEFAULT 1,
  `current_uses`  INT NOT NULL DEFAULT 0,
  `hsd`           DATETIME NOT NULL,
  `role_giftcode` VARCHAR(255) NOT NULL,
  `banned_giftcode`TINYINT(1) NOT NULL DEFAULT 0,
  `timecreate`    DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_code` (`giftcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_report (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_report` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(64) NOT NULL,
  `product_id` INT(11) DEFAULT NULL,
  `reason`     VARCHAR(255) NOT NULL,
  `detail`     TEXT DEFAULT NULL,
  `status`     ENUM('pending','reviewed','dismissed') DEFAULT 'pending',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product` (`product_id`),
  KEY `idx_status`  (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_messages (V4 - private messages)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_messages` (
  `id`            INT(11) NOT NULL AUTO_INCREMENT,
  `from_user`     VARCHAR(64) NOT NULL,
  `to_user`       VARCHAR(64) NOT NULL,
  `message`       TEXT NOT NULL,
  `is_read`       TINYINT(1) DEFAULT 0,
  `is_encrypted`  TINYINT(1) DEFAULT 0 COMMENT 'PQC encrypted',
  `created_at`    DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_from` (`from_user`),
  KEY `idx_to`   (`to_user`),
  KEY `idx_conv` (`from_user`,`to_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_card_deposit (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_card_deposit` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `taikhoan`    VARCHAR(64) NOT NULL,
  `loaithe`     VARCHAR(64) NOT NULL,
  `menh_gia`    BIGINT NOT NULL,
  `serial`      VARCHAR(255) NOT NULL,
  `pincode`     VARCHAR(255) NOT NULL,
  `status`      ENUM('pending','success','failed') DEFAULT 'pending',
  `actual_value`BIGINT DEFAULT 0,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_taikhoan` (`taikhoan`),
  KEY `idx_status`   (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: ws_email_verify (V4)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ws_email_verify` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(64) NOT NULL,
  `email`      VARCHAR(255) NOT NULL,
  `token`      VARCHAR(128) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used`       TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_token`    (`token`),
  KEY `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
