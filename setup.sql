-- ============================================================
--  Lauren's Portfolio — Database Setup
--  Run this once in phpMyAdmin → SQL tab
-- ============================================================

-- 1. Create the database
CREATE DATABASE IF NOT EXISTS lauren_portfolio
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE lauren_portfolio;

-- 2. Create the contacts table
CREATE TABLE IF NOT EXISTS contacts (
    id        INT          NOT NULL AUTO_INCREMENT,
    name      VARCHAR(255) NOT NULL,
    email     VARCHAR(255) NOT NULL,
    message   TEXT         NOT NULL,
    date      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
