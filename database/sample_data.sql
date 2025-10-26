-- Sample data for stationery store
USE stationery_store;

-- Insert sample products
INSERT INTO products (name, description, price, category, image_url, stock_quantity) VALUES
('Artisan Fountain Pen', 'Handcrafted fountain pen with gold nib, perfect for smooth writing experience', 2499.00, 'Pens', 'images/products/fountain-pen.jpg', 25),
('Premium Leather Notebook', 'Genuine leather bound notebook with 200 pages of premium paper', 1299.00, 'Notebooks', 'images/products/leather-notebook.jpg', 40),
('Executive Ballpoint Pen', 'Sleek stainless steel ballpoint pen with comfortable grip', 899.00, 'Pens', 'images/products/ballpoint-pen.jpg', 50),
('Calligraphy Ink Set', 'Set of 6 vibrant calligraphy inks with dropper bottles', 1599.00, 'Ink', 'images/products/ink-set.jpg', 30),
('Wooden Writing Desk Set', 'Elegant wooden desk set featuring pen holder and paperweight', 2999.00, 'Accessories', 'images/products/desk-set.jpg', 15),
('Vintage Writing Journal', 'Antique-style journal with handmade paper and leather cover', 1799.00, 'Notebooks', 'images/products/vintage-journal.jpg', 20),
('Professional Sketchbook', 'Heavyweight paper sketchbook for artists and designers', 999.00, 'Notebooks', 'images/products/sketchbook.jpg', 35),
('Luxury Pen Stand', 'Hand-polished marble pen stand with multiple slots', 1299.00, 'Accessories', 'images/products/pen-stand.jpg', 18),
('Colorful Gel Pen Pack', 'Set of 12 smooth-writing gel pens in assorted colors', 499.00, 'Pens', 'images/products/gel-pens.jpg', 60),
('Fountain Pen Ink Bottles', 'Premium fountain pen ink in 30ml bottles - various colors', 699.00, 'Ink', 'images/products/ink-bottles.jpg', 45),
('Executive Notebook Set', 'Set of 3 professional notebooks with premium covers', 1999.00, 'Notebooks', 'images/products/notebook-set.jpg', 25),
('Calligraphy Pen Set', 'Complete calligraphy set with various nibs and instruction guide', 2299.00, 'Pens', 'images/products/calligraphy-set.jpg', 12);

-- Insert sample orders
INSERT INTO orders (customer_name, customer_email, customer_phone, total_amount, order_details, status) VALUES
('Rajesh Kumar', 'rajesh.kumar@email.com', '9876543210', 3798.00, '[
    {"id": 1, "name": "Artisan Fountain Pen", "price": 2499.00, "quantity": 1},
    {"id": 2, "name": "Premium Leather Notebook", "price": 1299.00, "quantity": 1}
]', 'completed'),
('Priya Sharma', 'priya.sharma@email.com', '9876543211', 499.00, '[
    {"id": 9, "name": "Colorful Gel Pen Pack", "price": 499.00, "quantity": 1}
]', 'confirmed'),
('Amit Patel', 'amit.patel@email.com', '9876543212', 5897.00, '[
    {"id": 5, "name": "Wooden Writing Desk Set", "price": 2999.00, "quantity": 1},
    {"id": 8, "name": "Luxury Pen Stand", "price": 1299.00, "quantity": 1},
    {"id": 3, "name": "Executive Ballpoint Pen", "price": 899.00, "quantity": 1},
    {"id": 7, "name": "Professional Sketchbook", "price": 999.00, "quantity": 1}
]', 'pending');

-- Insert sample contact queries
INSERT INTO contact_queries (name, email, phone, message) VALUES
('Sanjay Mehta', 'sanjay.mehta@email.com', '9876543213', 'Interested in bulk order for corporate gifting. Please contact with catalog.'),
('Anita Desai', 'anita.desai@email.com', '9876543214', 'Do you have custom engraving service for fountain pens?'),
('Vikram Singh', 'vikram.singh@email.com', '9876543215', 'Looking for specific ink color - royal blue. When will it be available?');