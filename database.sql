-- TasteNest Food & Recipes Website
CREATE DATABASE IF NOT EXISTS food_recipes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE food_recipes;
SET FOREIGN_KEY_CHECKS=0; DROP TABLE IF EXISTS posts; DROP TABLE IF EXISTS categories; SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL UNIQUE,
 description VARCHAR(255) DEFAULT NULL,
 emoji VARCHAR(20) DEFAULT '🍽️',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE posts (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(150) NOT NULL,
 excerpt VARCHAR(255) NOT NULL,
 content TEXT NOT NULL,
 category_id INT NOT NULL,
 status ENUM('published','draft') NOT NULL DEFAULT 'draft',
 image_url VARCHAR(500) DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_posts_categories FOREIGN KEY(category_id) REFERENCES categories(id)
 ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
INSERT INTO categories(name,description,emoji) VALUES
('Breakfast','Easy and energising ways to start the day.','🥞'),
('Main Courses','Comforting meals for lunch and dinner.','🍝'),
('Desserts','Sweet treats for sharing and celebrating.','🍰');
INSERT INTO posts(title,excerpt,content,category_id,status,image_url) VALUES
('Fluffy Banana Pancakes','Soft, golden pancakes with banana and a touch of honey.','Ingredients\n- 1 ripe banana\n- 1 cup flour\n- 1 cup milk\n- 1 egg\n- 1 teaspoon baking powder\n- A little butter\n\nSteps\n1. Mash the banana in a bowl.\n2. Add flour, milk, egg and baking powder. Mix until combined.\n3. Warm a lightly buttered pan.\n4. Cook small portions until bubbles appear, then flip.\n5. Serve with honey and fresh fruit.',1,'published','https://images.unsplash.com/photo-1528207776546-365bb710ee93?auto=format&fit=crop&w=1000&q=80'),
('Avocado Breakfast Toast','A quick, fresh toast topped with creamy avocado and herbs.','Ingredients\n- 2 slices whole-grain bread\n- 1 ripe avocado\n- 1 teaspoon lemon juice\n- Salt and black pepper\n- Cherry tomatoes and parsley\n\nSteps\n1. Toast the bread until golden.\n2. Mash avocado with lemon juice, salt and pepper.\n3. Spread over toast.\n4. Add sliced tomatoes and parsley. Serve immediately.',1,'published','https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=1000&q=80'),
('Creamy Tomato Pasta','A cosy pasta dish with a simple tomato and cream sauce.','Ingredients\n- 250 g pasta\n- 1 tablespoon olive oil\n- 2 cloves garlic, minced\n- 1 cup tomato sauce\n- 1/3 cup cooking cream\n- Salt, pepper and basil\n\nSteps\n1. Cook pasta according to package instructions.\n2. Heat olive oil and cook garlic briefly.\n3. Add tomato sauce, salt and pepper. Simmer 5 minutes.\n4. Stir in cream and basil.\n5. Add drained pasta and toss.',2,'published','https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=1000&q=80'),
('Easy Chocolate Brownies','Rich chocolate brownies with a soft centre and crisp top.','Ingredients\n- 100 g melted butter\n- 1 cup sugar\n- 2 eggs\n- 1/2 cup cocoa powder\n- 3/4 cup flour\n- 1 teaspoon vanilla\n- A pinch of salt\n\nSteps\n1. Preheat oven to 180°C.\n2. Mix butter and sugar. Add eggs and vanilla.\n3. Fold in cocoa, flour and salt.\n4. Spread into a lined baking pan.\n5. Bake 20–25 minutes. Cool before slicing.',3,'published','https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1000&q=80');
