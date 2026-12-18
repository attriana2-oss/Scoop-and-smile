<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, s-maxage=60, stale-while-revalidate=300');
header('Access-Control-Allow-Origin: *');

$fallback = [
    ['name' => 'Strawberry Fields', 'category' => 'Klasik', 'description' => 'Stroberi segar · susu creamy', 'price' => 25000, 'image_url' => 'https://images.unsplash.com/photo-1560008581-09826d1de69e?auto=format&fit=crop&w=800&q=82', 'badge' => 'BEST SELLER'],
    ['name' => 'Choco Cloud', 'category' => 'Klasik', 'description' => 'Cokelat Belgia · dark fudge', 'price' => 27000, 'image_url' => 'https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=800&q=82', 'badge' => ''],
    ['name' => 'Mango Tango', 'category' => 'Spesial', 'description' => 'Mangga harum manis · lime', 'price' => 28000, 'image_url' => 'https://images.unsplash.com/photo-1501446529957-6226bd447c46?auto=format&fit=crop&w=800&q=82', 'badge' => 'SEASONAL'],
    ['name' => 'Vanilla Sunday', 'category' => 'Klasik', 'description' => 'Vanila Madagaskar · wafer', 'price' => 24000, 'image_url' => 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=800&q=82', 'badge' => ''],
    ['name' => 'Matcha Mellow', 'category' => 'Spesial', 'description' => 'Matcha Uji · white chocolate', 'price' => 29000, 'image_url' => 'https://images.unsplash.com/photo-1516559828984-fb3b99548b21?auto=format&fit=crop&w=800&q=82', 'badge' => ''],
    ['name' => 'Birthday Confetti', 'category' => 'Spesial', 'description' => 'Birthday cake · rainbow sprinkles', 'price' => 29000, 'image_url' => 'https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=800&q=82', 'badge' => 'HOUSE SPECIAL'],
];

$databaseUrl = getenv('DATABASE_URL');
if (!$databaseUrl) {
    echo json_encode($fallback, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    $parts = parse_url($databaseUrl);
    if (!$parts || empty($parts['host'])) throw new RuntimeException('Invalid database URL');
    $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=require', $parts['host'], $parts['port'] ?? 5432, ltrim($parts['path'] ?? '/neondb', '/'));
    $pdo = new PDO($dsn, rawurldecode($parts['user'] ?? ''), rawurldecode($parts['pass'] ?? ''), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $items = $pdo->query('SELECT name, category, description, price, image_url, badge FROM menu_items WHERE is_available = TRUE ORDER BY sort_order, id LIMIT 30')->fetchAll();
    echo json_encode($items ?: $fallback, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $error) {
    error_log('Scoop menu database unavailable: ' . $error->getMessage());
    http_response_code(200);
    echo json_encode($fallback, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
