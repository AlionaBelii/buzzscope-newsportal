--Users
CREATE TABLE users(
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    is_admin BOOLEAN
);
--Categories
CREATE TABLE categories(
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    name_eng VARCHAR(50) NOT NULL UNIQUE,
    name_ro VARCHAR(50) NOT NULL UNIQUE,
    name_ru VARCHAR(50) NOT NULL UNIQUE
);
--Posts
CREATE TABLE posts(
    post_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    category_id INT NOT NULL,
    user_id INT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(category_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);
--Comments
CREATE TABLE comments(
    comment_id INT PRIMARY KEY AUTO_INCREMENT,
    description TEXT NOT NULL,
    user_id INT NOT NULL,
    post_id INT DEFAULT NULL,
    parent_comment_id INT DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (post_id) REFERENCES posts(post_id),
    FOREIGN KEY (parent_comment_id) REFERENCES comments(comment_id)
);
