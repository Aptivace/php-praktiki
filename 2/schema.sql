CREATE TABLE products (
 id INT PRIMARY KEY AUTO_INCREMENT,
 name VARCHAR(150) NOT NULL,
 price DECIMAL(10,2) UNSIGNED NOT NULL
) ENGINE=InnoDB;
CREATE TABLE images (
 id INT PRIMARY KEY AUTO_INCREMENT,
 product_id INT NOT NULL,
 url VARCHAR(255) NOT NULL,
 FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;
INSERT INTO products(name,price) VALUES
 ('Смартфон Nova X',29990),('Беспроводные наушники',5490),('Куртка демисезонная',7800),
 ('Кроссовки беговые',6200),('PHP для начинающих',1150),('Умные часы',12490);
INSERT INTO images(product_id,url) VALUES
 (1,'upload/phone-1.svg'),
 (1,'upload/phone-2.svg'),
 (1,'upload/phone-3.svg'),
 (2,'upload/headphones-1.svg'),
 (2,'upload/headphones-2.svg'),
 (3,'upload/jacket-1.svg'),
 (3,'upload/jacket-2.svg'),
 (3,'upload/jacket-3.svg'),
 (3,'upload/jacket-4.svg'),
 (4,'upload/sneaker-1.svg'),
 (4,'upload/sneaker-2.svg'),
 (5,'upload/book-1.svg'),
 (6,'upload/watch-1.svg'),
 (6,'upload/watch-2.svg'),
 (6,'upload/watch-3.svg');
