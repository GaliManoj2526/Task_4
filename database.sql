-- database.sql

-- -----------------------------------------------------
-- Table `users`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(45) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL, -- MUST be a hashed password in a real app
  `role` ENUM('admin', 'editor', 'user') NOT NULL DEFAULT 'user',
  `full_name` VARCHAR(100) NULL,
  `mobile` VARCHAR(15) NULL,
  `joined_date` DATE NULL,
  PRIMARY KEY (`id`)
) ENGINE = InnoDB;

-- Insert initial users (Use the password 'test12345' for both)
-- In a real app, 'password_placeholder' should be password_hash('test12345', PASSWORD_DEFAULT)
INSERT INTO `users` (`username`, `password`, `role`, `full_name`, `mobile`, `joined_date`)
VALUES 
('admin', 'password_placeholder', 'admin', 'Super Admin', '0000000001', CURDATE()),
('editor_1', 'password_placeholder', 'editor', 'Editor Alpha', '9999999991', CURDATE());

-- -----------------------------------------------------
-- Table `posts`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `posts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `category` VARCHAR(50) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE = InnoDB;

-- Insert sample posts
INSERT INTO `posts` (`user_id`, `title`, `content`, `category`) VALUES
(1, 'System Update', 'We have introduced new features.', 'Admin, Editor'),
(2, 'My First Article', 'Excited to publish my first article.', 'Editor Tips'),
(1, 'Travel Story', 'Sharing my recent trip experience.', 'Travel Story');