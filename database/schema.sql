-- ============================================================
-- DelphianLogic CRUD — Database Schema
-- Engine: MySQL 8+   Charset: utf8mb4
-- ============================================================

CREATE DATABASE IF NOT EXISTS delphian_crud
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE delphian_crud;

-- -------------------------------------------------------
-- 1. tabs
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tabs` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `title`       VARCHAR(120)    NOT NULL,
    `icon`        VARCHAR(255)    NOT NULL DEFAULT '',   -- path or icon class name
    `sort_order`  SMALLINT        NOT NULL DEFAULT 0,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                  ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------
-- 2. slides
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `slides` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `tab_id`      INT UNSIGNED    NOT NULL,
    `badge_text`  VARCHAR(120)    NOT NULL DEFAULT '',
    `title`       VARCHAR(255)    NOT NULL,
    `description` TEXT            NOT NULL,
    `cta_text`    VARCHAR(80)     NOT NULL DEFAULT 'Learn More',
    `cta_link`    VARCHAR(500)    NOT NULL DEFAULT '#',
    `image_path`  VARCHAR(500)    NOT NULL DEFAULT '',
    `sort_order`  SMALLINT        NOT NULL DEFAULT 0,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                  ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_slides_tab`
        FOREIGN KEY (`tab_id`) REFERENCES `tabs` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX `idx_tab_sort`   (`tab_id`, `sort_order`),
    INDEX `idx_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
