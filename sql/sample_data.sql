-- Sample Data for T-Shirt Store
-- Insert sample products and variants

USE tshirt_store;

-- Insert sample products
INSERT INTO products (name, slug, description, category_id, base_price, image_url, is_featured, is_active, meta_title, meta_description) VALUES
('Classic Cotton Casual Tee', 'classic-cotton-casual-tee', 'A comfortable and versatile cotton t-shirt perfect for everyday wear. Made from 100% premium cotton with a relaxed fit that moves with you throughout the day.', 1, 24.99, 'images/tshirt-casual-1.jpg', 1, 1, 'Classic Cotton Casual T-Shirt', 'Comfortable cotton t-shirt for everyday casual wear'),

('Professional Business Tee', 'professional-business-tee', 'Elevate your professional wardrobe with this sophisticated t-shirt. Designed with a tailored fit and premium fabric blend for a polished look in business casual settings.', 2, 34.99, 'images/tshirt-formal-1.jpg', 1, 1, 'Professional Business T-Shirt', 'Sophisticated t-shirt for business casual environments'),

('Athletic Performance Tee', 'athletic-performance-tee', 'Stay cool and comfortable during workouts with this moisture-wicking performance t-shirt. Features advanced breathable fabric technology for optimal athletic performance.', 3, 29.99, 'images/tshirt-breathable-1.jpg', 1, 1, 'Athletic Performance T-Shirt', 'Moisture-wicking athletic t-shirt for peak performance'),

('Cozy Winter Comfort Tee', 'cozy-winter-comfort-tee', 'Stay warm and comfortable with this thick, cozy t-shirt perfect for cooler weather. Made from a soft cotton blend that provides extra warmth without sacrificing comfort.', 4, 32.99, 'images/placeholder.jpg', 0, 1, 'Cozy Winter Comfort T-Shirt', 'Warm and comfortable t-shirt for cooler weather'),

('Long Sleeve Essential Tee', 'long-sleeve-essential-tee', 'A wardrobe essential featuring long sleeves for extended coverage and style. Perfect for layering or wearing alone, crafted from soft, durable fabric.', 5, 27.99, 'images/placeholder.jpg', 1, 1, 'Long Sleeve Essential T-Shirt', 'Essential long sleeve t-shirt for extended coverage'),

('Premium Casual Blend Tee', 'premium-casual-blend-tee', 'Experience ultimate comfort with this premium cotton-poly blend t-shirt. Features a modern fit and superior softness for all-day comfort.', 1, 26.99, 'images/placeholder.jpg', 0, 1, 'Premium Casual Blend T-Shirt', 'Premium cotton-poly blend for ultimate comfort'),

('Executive Formal Tee', 'executive-formal-tee', 'Make a statement in professional settings with this executive-level formal t-shirt. Designed with attention to detail and premium materials.', 2, 39.99, 'images/placeholder.jpg', 0, 1, 'Executive Formal T-Shirt', 'Executive-level formal t-shirt for professional settings'),

('Sport Breathable Pro Tee', 'sport-breathable-pro-tee', 'Professional-grade athletic t-shirt with advanced breathable technology. Perfect for serious athletes and fitness enthusiasts.', 3, 35.99, 'images/placeholder.jpg', 1, 1, 'Sport Breathable Pro T-Shirt', 'Professional athletic t-shirt with breathable technology');

-- Insert product variants for each product
-- Product 1: Classic Cotton Casual Tee
INSERT INTO product_variants (product_id, sku, size, color, stock_quantity, price_adjustment) VALUES
(1, 'CCT-S-GREY', 'S', 'grey', 25, 0.00),
(1, 'CCT-M-GREY', 'M', 'grey', 30, 0.00),
(1, 'CCT-L-GREY', 'L', 'grey', 35, 0.00),
(1, 'CCT-XL-GREY', 'XL', 'grey', 20, 2.00),
(1, 'CCT-XXL-GREY', 'XXL', 'grey', 15, 4.00),
(1, 'CCT-S-BLUE', 'S', 'blue', 20, 0.00),
(1, 'CCT-M-BLUE', 'M', 'blue', 25, 0.00),
(1, 'CCT-L-BLUE', 'L', 'blue', 30, 0.00),
(1, 'CCT-XL-BLUE', 'XL', 'blue', 18, 2.00),
(1, 'CCT-S-GREEN', 'S', 'green', 15, 0.00),
(1, 'CCT-M-GREEN', 'M', 'green', 20, 0.00),
(1, 'CCT-L-GREEN', 'L', 'green', 25, 0.00);

-- Product 2: Professional Business Tee
INSERT INTO product_variants (product_id, sku, size, color, stock_quantity, price_adjustment) VALUES
(2, 'PBT-S-BLACK', 'S', 'black', 20, 0.00),
(2, 'PBT-M-BLACK', 'M', 'black', 25, 0.00),
(2, 'PBT-L-BLACK', 'L', 'black', 30, 0.00),
(2, 'PBT-XL-BLACK', 'XL', 'black', 15, 2.00),
(2, 'PBT-S-WHITE', 'S', 'white', 18, 0.00),
(2, 'PBT-M-WHITE', 'M', 'white', 22, 0.00),
(2, 'PBT-L-WHITE', 'L', 'white', 28, 0.00),
(2, 'PBT-XL-WHITE', 'XL', 'white', 12, 2.00),
(2, 'PBT-S-BLUE', 'S', 'blue', 15, 0.00),
(2, 'PBT-M-BLUE', 'M', 'blue', 20, 0.00);

-- Product 3: Athletic Performance Tee
INSERT INTO product_variants (product_id, sku, size, color, stock_quantity, price_adjustment) VALUES
(3, 'APT-S-GREEN', 'S', 'green', 22, 0.00),
(3, 'APT-M-GREEN', 'M', 'green', 28, 0.00),
(3, 'APT-L-GREEN', 'L', 'green', 32, 0.00),
(3, 'APT-XL-GREEN', 'XL', 'green', 18, 2.00),
(3, 'APT-XXL-GREEN', 'XXL', 'green', 10, 4.00),
(3, 'APT-S-BLUE', 'S', 'blue', 20, 0.00),
(3, 'APT-M-BLUE', 'M', 'blue', 25, 0.00),
(3, 'APT-L-BLUE', 'L', 'blue', 30, 0.00),
(3, 'APT-S-BLACK', 'S', 'black', 18, 0.00),
(3, 'APT-M-BLACK', 'M', 'black', 23, 0.00);

-- Product 4: Cozy Winter Comfort Tee
INSERT INTO product_variants (product_id, sku, size, color, stock_quantity, price_adjustment) VALUES
(4, 'CWC-S-GREY', 'S', 'grey', 15, 0.00),
(4, 'CWC-M-GREY', 'M', 'grey', 20, 0.00),
(4, 'CWC-L-GREY', 'L', 'grey', 25, 0.00),
(4, 'CWC-XL-GREY', 'XL', 'grey', 12, 2.00),
(4, 'CWC-S-BLACK', 'S', 'black', 18, 0.00),
(4, 'CWC-M-BLACK', 'M', 'black', 22, 0.00),
(4, 'CWC-L-BLACK', 'L', 'black', 28, 0.00);

-- Product 5: Long Sleeve Essential Tee
INSERT INTO product_variants (product_id, sku, size, color, stock_quantity, price_adjustment) VALUES
(5, 'LSE-S-WHITE', 'S', 'white', 20, 0.00),
(5, 'LSE-M-WHITE', 'M', 'white', 25, 0.00),
(5, 'LSE-L-WHITE', 'L', 'white', 30, 0.00),
(5, 'LSE-XL-WHITE', 'XL', 'white', 15, 2.00),
(5, 'LSE-S-GREY', 'S', 'grey', 18, 0.00),
(5, 'LSE-M-GREY', 'M', 'grey', 23, 0.00),
(5, 'LSE-L-GREY', 'L', 'grey', 28, 0.00),
(5, 'LSE-S-BLUE', 'S', 'blue', 16, 0.00),
(5, 'LSE-M-BLUE', 'M', 'blue', 21, 0.00);

-- Product 6: Premium Casual Blend Tee
INSERT INTO product_variants (product_id, sku, size, color, stock_quantity, price_adjustment) VALUES
(6, 'PCB-S-PURPLE', 'S', 'purple', 12, 0.00),
(6, 'PCB-M-PURPLE', 'M', 'purple', 18, 0.00),
(6, 'PCB-L-PURPLE', 'L', 'purple', 22, 0.00),
(6, 'PCB-S-YELLOW', 'S', 'yellow', 10, 0.00),
(6, 'PCB-M-YELLOW', 'M', 'yellow', 15, 0.00),
(6, 'PCB-L-YELLOW', 'L', 'yellow', 20, 0.00);

-- Product 7: Executive Formal Tee
INSERT INTO product_variants (product_id, sku, size, color, stock_quantity, price_adjustment) VALUES
(7, 'EFT-S-BLACK', 'S', 'black', 15, 0.00),
(7, 'EFT-M-BLACK', 'M', 'black', 20, 0.00),
(7, 'EFT-L-BLACK', 'L', 'black', 25, 0.00),
(7, 'EFT-XL-BLACK', 'XL', 'black', 12, 2.00),
(7, 'EFT-S-WHITE', 'S', 'white', 12, 0.00),
(7, 'EFT-M-WHITE', 'M', 'white', 18, 0.00);

-- Product 8: Sport Breathable Pro Tee
INSERT INTO product_variants (product_id, sku, size, color, stock_quantity, price_adjustment) VALUES
(8, 'SBP-S-RED', 'S', 'red', 20, 0.00),
(8, 'SBP-M-RED', 'M', 'red', 25, 0.00),
(8, 'SBP-L-RED', 'L', 'red', 30, 0.00),
(8, 'SBP-XL-RED', 'XL', 'red', 15, 2.00),
(8, 'SBP-S-BLACK', 'S', 'black', 18, 0.00),
(8, 'SBP-M-BLACK', 'M', 'black', 23, 0.00),
(8, 'SBP-L-BLACK', 'L', 'black', 28, 0.00);

