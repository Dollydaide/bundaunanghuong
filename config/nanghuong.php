<?php

// Dữ liệu nội dung của website. Sửa tại đây để cập nhật menu, chi nhánh, liên hệ.
return [
    'name' => 'Nàng Hương',
    'tagline' => 'Vị của mẹ, tình của nhà',
    'phone' => '0974 969 983',
    'phone_raw' => '0974969983',
    'email' => 'lienhe@nanghuong.vn',
    'branch_count' => '30+',

    // Giá tính theo nghìn đồng (K). 'p1' = phần 1 người, 'p2' = phần 2 người.
    'featured' => [
        'name' => 'Bún Đậu Đặc Biệt',
        'desc' => 'Đậu, thịt bắp, chả cốm, nem rán, dồi sụn',
        'p1' => 50,
        'p2' => 100,
    ],

    'menu_main' => [
        ['name' => 'Bún Đậu Thượng Hạng', 'desc' => 'Đậu, thịt bắp, chả cốm, nem rán, dồi sụn, chả ốc', 'p1' => 65, 'p2' => 130],
        ['name' => 'Bún Đậu Đặc Biệt', 'desc' => 'Đậu, thịt bắp, chả cốm, nem rán, dồi sụn', 'p1' => 50, 'p2' => 100, 'hot' => true],
        ['name' => 'Bún Đậu Nem Chả Cốm', 'desc' => 'Đậu, thịt bắp, chả cốm, nem rán', 'p1' => 42, 'p2' => 84],
        ['name' => 'Bún Đậu Chả Cốm', 'desc' => 'Đậu, thịt bắp, chả cốm', 'p1' => 35, 'p2' => 70],
    ],

    'menu_extra' => [
        ['Rau', 5], ['Bún', 5], ['Đậu', 6], ['Thịt', 15], ['Dồi Sụn', 20],
        ['Nem Rán', 15], ['Chả Cốm', 15], ['Chả Ốc', 15], ['Chả Cua', 15], ['Chả Sụn', 15],
    ],

    'menu_drinks' => [
        ['Trà Đá', 2], ['Nước Suối', 8], ['Trà Tắc', 10], ['Trà Đào', 15], ['Nước Dâu Tằm', 15],
        ['7Up', 15], ['Pepsi', 15], ['Sting Dâu', 15], ['Coca Cola', 15], ['Nước Sấu', 15],
    ],
    // Địa chỉ mang tính minh họa, thay bằng địa chỉ thật của các chi nhánh.
    'branches' => [
        ['city' => 'Cà Mau', 'name' => 'Nàng Hương – Quán gốc', 'address' => 'Đầu hẻm gần chợ, TP. Cà Mau', 'hours' => '6:00 – 21:00', 'flagship' => true],
        ['city' => 'Cần Thơ', 'name' => 'Nàng Hương – Ninh Kiều', 'address' => 'Quận Ninh Kiều, TP. Cần Thơ', 'hours' => '7:00 – 22:00', 'flagship' => false],
        ['city' => 'TP. Hồ Chí Minh', 'name' => 'Nàng Hương – Quận 1', 'address' => 'Quận 1, TP. Hồ Chí Minh', 'hours' => '7:00 – 22:00', 'flagship' => false],
        ['city' => 'TP. Hồ Chí Minh', 'name' => 'Nàng Hương – Thủ Đức', 'address' => 'TP. Thủ Đức, TP. Hồ Chí Minh', 'hours' => '7:00 – 22:00', 'flagship' => false],
        ['city' => 'Bạc Liêu', 'name' => 'Nàng Hương – Bạc Liêu', 'address' => 'TP. Bạc Liêu', 'hours' => '7:00 – 21:00', 'flagship' => false],
        ['city' => 'Sóc Trăng', 'name' => 'Nàng Hương – Sóc Trăng', 'address' => 'TP. Sóc Trăng', 'hours' => '7:00 – 21:00', 'flagship' => false],
    ],
];

