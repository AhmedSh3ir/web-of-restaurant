CREATE DATABASE IF NOT EXISTS restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_db;

DROP TABLE IF EXISTS order_items, orders, reservations, messages, menu_items, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer'
);

CREATE TABLE menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name_en VARCHAR(100) NOT NULL,
  name_ar VARCHAR(100) NOT NULL,
  desc_en VARCHAR(255),
  desc_ar VARCHAR(255),
  price DECIMAL(8,2) NOT NULL,
  category VARCHAR(20) NOT NULL,
  image VARCHAR(100) NOT NULL DEFAULT 'placeholder.svg',
  is_popular TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  address VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  notes VARCHAR(255),
  total DECIMAL(10,2) NOT NULL,
  status ENUM('pending','preparing','delivered','cancelled') NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  item_id INT NOT NULL,
  qty INT NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (item_id) REFERENCES menu_items(id)
);

CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  res_date DATE NOT NULL,
  res_time TIME NOT NULL,
  guests INT NOT NULL,
  notes VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL
);

-- Admin account: admin@restaurant.com / admin123
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin', 'admin@restaurant.com', '01000000000', '$2y$10$PAlSIqa1Yno3xQizf2fd3OU34TjCXsx3z6B3LkW3HiYZxK3FzS0ri', 'admin');

INSERT INTO menu_items (name_en, name_ar, desc_en, desc_ar, price, category, image, is_popular) VALUES
('Mixed Grill','مشاوي مشكلة','Kofta, kebab and chicken tikka with rice','كفتة وكباب وشيش طاووق مع أرز',280,'grill','item1.svg',1),
('Grilled Chicken','فراخ مشوية','Half chicken with garlic sauce and fries','نصف فرخة مشوية مع صوص الثوم وبطاطس',150,'grill','item2.svg',1),
('Beef Burger','برجر لحم','Beef patty, cheese, lettuce, tomato','برجر لحم مع جبنة وخس وطماطم',120,'grill','item3.svg',1),
('Shish Tawook','شيش طاووق','Marinated chicken skewers','أسياخ دجاج متبلة',135,'grill','item4.svg',0),
('Margherita Pizza','بيتزا مارجريتا','Tomato sauce, mozzarella, basil','صوص طماطم وموزاريلا وريحان',110,'pizza','item5.svg',1),
('Pepperoni Pizza','بيتزا بيبروني','Pepperoni and extra cheese','بيبروني وجبنة إضافية',140,'pizza','item6.svg',1),
('Veggie Pizza','بيتزا خضار','Peppers, olives, mushrooms','فلفل وزيتون وعيش غراب',120,'pizza','item7.svg',0),
('Alfredo Pasta','مكرونة ألفريدو','Creamy sauce with chicken','صوص كريمة مع قطع الدجاج',105,'pasta','item8.svg',1),
('Spaghetti Bolognese','سباجيتي بولونيز','Rich beef tomato sauce','صوص لحم وطماطم غني',100,'pasta','item9.svg',0),
('Penne Arrabbiata','بيني أرابياتا','Spicy tomato sauce','صوص طماطم حار',90,'pasta','item10.svg',0),
('Caesar Salad','سلطة سيزر','Lettuce, croutons, parmesan','خس وخبز محمص وبارميزان',75,'salad','item11.svg',1),
('Greek Salad','سلطة يونانية','Feta, olives, cucumber, tomato','جبنة فيتا وزيتون وخيار وطماطم',70,'salad','item12.svg',0),
('Tabbouleh','تبولة','Parsley, bulgur, lemon','بقدونس وبرغل وليمون',55,'salad','item13.svg',0),
('Chocolate Cake','كيك شوكولاتة','Warm cake with chocolate sauce','كيك دافئ مع صوص الشوكولاتة',65,'dessert','item14.svg',1),
('Om Ali','أم علي','Traditional Egyptian dessert','الحلوى المصرية التقليدية',60,'dessert','item15.svg',1),
('Ice Cream','آيس كريم','Three scoops of your choice','ثلاث أحجام من اختيارك',45,'dessert','item16.svg',0),
('Fresh Orange Juice','عصير برتقال طازج','Squeezed to order','معصور على الطلب',40,'drinks','item17.svg',0),
('Mint Lemonade','ليمون بالنعناع','Cold and refreshing','بارد ومنعش',35,'drinks','item18.svg',0),
('Turkish Coffee','قهوة تركي','Classic coffee','قهوة تركي كلاسيك',30,'drinks','item19.svg',0),
('Soft Drink','مشروب غازي','Can 330ml','علبة 330 مل',20,'drinks','item20.svg',0);
