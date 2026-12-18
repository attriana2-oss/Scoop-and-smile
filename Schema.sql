CREATE TABLE IF NOT EXISTS menu_items (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    category VARCHAR(30) NOT NULL CHECK (category IN ('Klasik', 'Spesial')),
    description VARCHAR(220) NOT NULL DEFAULT '',
    price INTEGER NOT NULL CHECK (price >= 0),
    image_url TEXT NOT NULL DEFAULT '',
    badge VARCHAR(40) NOT NULL DEFAULT '',
    is_available BOOLEAN NOT NULL DEFAULT TRUE,
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

INSERT INTO menu_items (name, category, description, price, image_url, badge, sort_order) VALUES
('Strawberry Fields', 'Klasik', 'Stroberi segar · susu creamy', 25000, 'https://images.unsplash.com/photo-1560008581-09826d1de69e?auto=format&fit=crop&w=800&q=82', 'BEST SELLER', 1),
('Choco Cloud', 'Klasik', 'Cokelat Belgia · dark fudge', 27000, 'https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=800&q=82', '', 2),
('Mango Tango', 'Spesial', 'Mangga harum manis · lime', 28000, 'https://images.unsplash.com/photo-1501446529957-6226bd447c46?auto=format&fit=crop&w=800&q=82', 'SEASONAL', 3),
('Vanilla Sunday', 'Klasik', 'Vanila Madagaskar · wafer', 24000, 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=800&q=82', '', 4),
('Matcha Mellow', 'Spesial', 'Matcha Uji · white chocolate', 29000, 'https://images.unsplash.com/photo-1516559828984-fb3b99548b21?auto=format&fit=crop&w=800&q=82', '', 5),
('Birthday Confetti', 'Spesial', 'Birthday cake · rainbow sprinkles', 29000, 'https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=800&q=82', 'HOUSE SPECIAL', 6)
ON CONFLICT DO NOTHING;
