-- PHP MySQL CRUD Application: database export
-- Import with:  mysql -h HOST -P PORT -u USER -p DBNAME < sql/employees.sql
-- (On XAMPP/MAMP create a database named crud_demo first, then import via phpMyAdmin.)

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `employees`;
CREATE TABLE `employees` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `salary` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `employees` (`name`, `address`, `salary`) VALUES
('Kemba Joseph', 'Grand Anse, St. George, Grenada', 3200.00),
('Andre Phillip', 'Grenville, St. Andrew, Grenada', 2800.50),
('Shanice Charles', 'Gouyave, St. John, Grenada', 3500.00);
