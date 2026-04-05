CREATE DATABASE IF NOT EXISTS shelftrack_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shelftrack_portal;

DROP TABLE IF EXISTS catalog_items;
DROP TABLE IF EXISTS portal_users;

CREATE TABLE portal_users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL UNIQUE,
    user_passhash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE catalog_items (
    item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title_name VARCHAR(180) NOT NULL,
    author_name VARCHAR(180) NOT NULL,
    release_year SMALLINT UNSIGNED NOT NULL,
    genre_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO portal_users (user_name, user_passhash) VALUES
('librarian', '$2y$12$bKS.uByAUng4C55Xjel8weS2RKYkbjsDEB.N5E6QQ796VtxS3O4D.'),
('catalogadmin', '$2y$12$u4qMIfHxvGVtq18QpjbnF.ZjzAd1nmrAoQ3tvWxq/YB2auNFgJip2');

INSERT INTO catalog_items (title_name, author_name, release_year, genre_name) VALUES
('The Quiet Shelf', 'Marta Bell', 2021, 'Contemporary Fiction'),
('Atlas of Forgotten Streets', 'Julian Mercer', 2018, 'Adventure'),
('Blue Lantern Recipes', 'Sofia Marin', 2024, 'Cooking');
