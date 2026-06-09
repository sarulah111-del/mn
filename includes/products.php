<?php
$products = [
    ['id'=>1,  'name'=>'Batik Tulis Jogja Premium', 'cat'=>'fashion',    'price'=>285000, 'old_price'=>380000, 'icon'=>'👘', 'badge'=>'sale',  'rating'=>4.8, 'reviews'=>234],
    ['id'=>2,  'name'=>'Keripik Tempe Malang',       'cat'=>'kuliner',    'price'=>35000,  'old_price'=>null,   'icon'=>'🍪', 'badge'=>'new',   'rating'=>4.9, 'reviews'=>891],
    ['id'=>3,  'name'=>'Tas Anyam Rotan Bali',        'cat'=>'kerajinan',  'price'=>175000, 'old_price'=>220000, 'icon'=>'👜', 'badge'=>'sale',  'rating'=>4.7, 'reviews'=>156],
    ['id'=>4,  'name'=>'Smartphone Mid-Range',         'cat'=>'elektronik', 'price'=>2850000,'old_price'=>null,   'icon'=>'📱', 'badge'=>null,    'rating'=>4.6, 'reviews'=>432],
    ['id'=>5,  'name'=>'Serum Vitamin C Lokal',        'cat'=>'kecantikan', 'price'=>89000,  'old_price'=>null,   'icon'=>'💄', 'badge'=>'new',   'rating'=>4.9, 'reviews'=>1204],
    ['id'=>6,  'name'=>'Kain Tenun NTT',               'cat'=>'fashion',    'price'=>320000, 'old_price'=>null,   'icon'=>'🧵', 'badge'=>null,    'rating'=>4.8, 'reviews'=>87],
    ['id'=>7,  'name'=>'Sambal Matah Bali',             'cat'=>'kuliner',    'price'=>45000,  'old_price'=>null,   'icon'=>'🌶️','badge'=>'new',   'rating'=>5.0, 'reviews'=>2301],
    ['id'=>8,  'name'=>'Wayang Kulit Mini',             'cat'=>'kerajinan',  'price'=>195000, 'old_price'=>null,   'icon'=>'🎭', 'badge'=>null,    'rating'=>4.7, 'reviews'=>63],
    ['id'=>9,  'name'=>'Earphone Wireless',             'cat'=>'elektronik', 'price'=>450000, 'old_price'=>599000, 'icon'=>'🎧', 'badge'=>'sale',  'rating'=>4.5, 'reviews'=>678],
    ['id'=>10, 'name'=>'Masker Spirulina',              'cat'=>'kecantikan', 'price'=>65000,  'old_price'=>null,   'icon'=>'🌿', 'badge'=>null,    'rating'=>4.8, 'reviews'=>445],
    ['id'=>11, 'name'=>'Baju Kebaya Modern',            'cat'=>'fashion',    'price'=>420000, 'old_price'=>null,   'icon'=>'👗', 'badge'=>null,    'rating'=>4.9, 'reviews'=>199],
    ['id'=>12, 'name'=>'Kopi Flores Single Origin',    'cat'=>'kuliner',    'price'=>95000,  'old_price'=>null,   'icon'=>'☕', 'badge'=>'new',   'rating'=>4.9, 'reviews'=>567],
];

function formatRupiah(int $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function renderStars(float $rating): string {
    return str_repeat('★', (int)floor($rating));
}
