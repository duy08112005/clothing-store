<?php
namespace App\Controllers;
use eftec\bladeone\BladeOne;

class HomeController {
    public function index() {
        $views = __DIR__ . '/../../views';
        $cache = __DIR__ . '/../../cache';
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);

        // Banner (nhiều slide)
        $banner = [
            'slides' => [
                [
                    'image' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=1200&q=80',
                    'title' => 'Thời trang hiện đại cho mọi nhà',
                    'subtitle' => 'Ưu đãi lớn, giao hàng toàn quốc',
                ],
                [
                    'image' => 'https://thietkewebchuyen.com/wp-content/uploads/thiet-ke-banner-website-anh-bia-Facebook-shop-thoi-trang-quan-ao-8.jpg',
                    'title' => 'Sale Sốc Mùa Hè',
                    'subtitle' => 'Giảm giá đến 50% cho mọi đơn hàng',
                ],
                [
                    'image' => 'https://images.unsplash.com/photo-1521747116042-5a810fda9664?auto=format&fit=crop&w=1200&q=80',
                    'title' => 'Phong cách trẻ trung, năng động',
                    'subtitle' => 'Khám phá bộ sưu tập mới nhất của chúng tôi',
                ],
            ]
        ];
                 
        // Tin tức (demo)
        $news = [
            [
                'title' => 'BST Hè 2025: Sắc màu bùng nổ',
                'desc' => 'Khám phá bộ sưu tập mới nhất với chất liệu mát mẻ, kiểu dáng trẻ trung.',
                'date' => '2025-07-20',
                'image' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'title' => 'BST Thu Đông 2025: Xu hướng mới',
                'desc' => 'Cập nhật những xu hướng thời trang mới nhất cho mùa thu đông.',
                'date' => '2025-08-15',
                'image' => 'https://kenh14cdn.com/203336854389633024/2023/3/22/photo1679460233459-1679460233542125707125.jpg',
            ],
            [
                'title' => 'BST Xuân Hè 2025: Sắc màu tươi sáng',
                'desc' => 'Khám phá bộ sưu tập mới với những gam màu nổi bật.',
                'date' => '2025-09-10',
                'image' => 'https://images.unsplash.com/photo-1521747116042-5a810fda9664?auto=format&fit=crop&w=400&q=80',
            ]
        ];

        // Danh mục
        $categories = \App\Models\Category::all();

        // Sản phẩm nổi bật (lấy 6 sản phẩm đầu)
        $products = array_slice(\App\Models\Product::all(), 0, 6);

        // Thông tin liên hệ
        $contact = [
            'address' => '123 Đường Thời Trang, Hà Nội',
            'phone' => '0123 456 789',
            'email' => 'support@clothingstore.vn',
        ];

        echo $blade->run("home", [
            'title' => 'Trang Chủ',
            'banner' => $banner,
            'news' => $news,
            'categories' => $categories,
            'products' => $products,
            'contact' => $contact,
        ]);
    }
}