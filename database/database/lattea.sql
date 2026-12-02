CREATE DATABASE IF NOT EXISTS lattea_coffee CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lattea_coffee;

DROP TABLE IF EXISTS products, promos, categories;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  slug VARCHAR(50) NOT NULL UNIQUE,
  sort_order TINYINT NOT NULL DEFAULT 0
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  price_reg INT UNSIGNED NOT NULL,
  price_large INT UNSIGNED NULL,
  image VARCHAR(120) NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  is_favorite TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE promos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('combo','promo','pengumuman') NOT NULL,
  title VARCHAR(120) NOT NULL,
  description TEXT,
  price INT UNSIGNED NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (id, name, slug, sort_order) VALUES
(1,'Coffee','coffee',1),(2,'Non-Coffee','non-coffee',2),(3,'Tea','tea',3),(4,'Toast','toast',4),(5,'Combo','combo',5);

-- Harga diambil dari menu fisik Lattea (foto Gambar 2.4). Deskripsi bersifat usulan, mohon dikonfirmasi pemilik.
INSERT INTO products (category_id,name,description,price_reg,price_large,image,is_available,is_favorite) VALUES
(1,'Es Americano (No Sugar)','Espresso dari biji kopi premium dengan air dan es, tanpa tambahan gula.',12000,15000,'es-americano.jpg',1,0),
(1,'Es Caffe Latte','Espresso dan susu segar yang lembut, disajikan dingin.',12000,17000,'es-caffe-latte.jpg',1,0),
(1,'Es Kopi Susu Gula Aren','Kopi susu dengan manis gula aren yang khas.',13000,18000,'es-kopi-susu-gula-aren.jpg',1,0),
(1,'Es Kopi Milk Marie','Kopi susu dengan sentuhan rasa biskuit Marie.',12000,17000,'es-kopi-milk-marie.jpg',1,0),
(1,'Es Hazelnut Latte','Latte dengan aroma hazelnut yang gurih dan harum.',12000,17000,'es-hazelnut-latte.jpg',1,0),
(1,'Es Caramel Latte','Latte dengan saus karamel yang manis dan lembut.',12000,17000,'es-caramel-latte.jpg',1,0),
(1,'Es ButterScotch Latte','Perpaduan espresso bahan premium dan saus butterscotch creamy. Opsi tambah espresso shot.',13000,18000,'es-butterscotch-latte.jpg',1,1),
(1,'Es Creamy Butterscotch Latte','Butterscotch latte dengan krim lebih tebal dan rasa lebih kaya.',15000,20000,'es-creamy-butterscotch-latte.jpg',1,0),
(1,'Tambahan Espresso Shot','Tambahan satu shot espresso untuk minuman pilihanmu.',3000,NULL,'espresso-shot.jpg',1,0),
(2,'Es Chocolate','Coklat dingin yang pekat dan creamy.',15000,18000,'es-chocolate.jpg',1,0),
(2,'Es Matcha Latte','Matcha dengan susu segar, segar dan tidak terlalu manis.',15000,18000,'es-matcha-latte.jpg',1,1),
(2,'Es Red Velvet','Minuman red velvet manis dengan tekstur lembut.',12000,17000,'es-red-velvet.jpg',1,0),
(2,'Es Taro Latte','Taro latte creamy dengan aroma ubi ungu.',12000,17000,'es-taro-latte.jpg',1,0),
(2,'Es Cotton Candy','Minuman manis beraroma permen kapas.',12000,17000,'es-cotton-candy.jpg',1,0),
(3,'Es Teh Original','Teh seduh segar dengan gula asli.',3000,NULL,'es-teh-original.jpg',1,1),
(3,'Es Teh Kampoel','Teh dengan cita rasa kental khas teh kampung.',5000,NULL,'es-teh-kampoel.jpg',1,0),
(3,'Es Teh Lemon','Teh seduh segar dengan perasan lemon.',5000,NULL,'es-teh-lemon.jpg',1,0),
(3,'Es Teh Lychee','Teh dengan rasa leci yang segar dan manis.',7000,NULL,'es-teh-lychee.jpg',1,0),
(3,'Es Teh Tropical','Teh dengan sentuhan rasa buah tropis.',9000,NULL,'es-teh-tropical.jpg',1,0),
(3,'Es Thai Tea','Thai tea creamy dan manis.',10000,NULL,'es-thai-tea.jpg',1,0),
(4,'Toast Chocolate','Roti bakar homemade tanpa pengawet dengan selai coklat.',14000,NULL,'toast-chocolate.jpg',1,0),
(4,'Toast Choco Hazelnut','Roti bakar homemade dengan selai coklat hazelnut.',14000,NULL,'toast-choco-hazelnut.jpg',1,0),
(4,'Toast Strawberry','Roti bakar homemade dengan selai stroberi.',12000,NULL,'toast-strawberry.jpg',1,0),
(4,'Toast Blueberry','Roti bakar homemade dengan selai blueberry.',12000,NULL,'toast-blueberry.jpg',1,0),
(4,'Toast Butter Cream','Roti bakar homemade dengan butter cream yang lembut.',14000,NULL,'toast-butter-cream.jpg',1,0),
(4,'Toast Spesial Keju','Roti bakar homemade dengan keju yang melimpah.',15000,NULL,'toast-spesial-keju.jpg',1,0),
(4,'Toast Karamel','Roti bakar homemade dengan saus karamel.',12000,NULL,'toast-karamel.jpg',1,0),
(5,'Paket Combo Coffee + Toast','Reg coffee + toast. Pilih topping: chocolate, white choco, kaya, atau strawberry.',25000,NULL,'combo-coffee-toast.jpg',1,0),
(5,'Paket Combo Matcha + Toast','Reg matcha + toast. Pilih topping: chocolate, white choco, kaya, atau strawberry.',25000,NULL,'combo-matcha-toast.jpg',1,0);

INSERT INTO promos (type,title,description,price) VALUES
('combo','Paket Combo Coffee + Toast','Reg coffee dan toast pilihan topping chocolate, white choco, kaya, atau strawberry.',25000),
('combo','Paket Combo Matcha + Toast','Reg matcha dan toast pilihan topping chocolate, white choco, kaya, atau strawberry.',25000),
('pengumuman','Pengumuman perubahan harga','Jika ada perubahan harga, kabar akan dipasang di halaman ini minimal 10 hari sebelum berlaku.',NULL);

-- Menandai menu kosong: UPDATE products SET is_available = 0 WHERE id = 1;
