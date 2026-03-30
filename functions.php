<?php

// 1. Xóa /category/ khỏi link
// add_filter('category_link', function($termlink) {
//     return str_replace('/category/', '/', $termlink);
// }, 10, 1);

// // 2. Ép WordPress hiểu đường dẫn phân cấp là Category
// add_action('init', function() {
//     // Chỉ rewrite nếu đường dẫn đó thực sự là một Category
//     // Quy tắc này giúp ưu tiên Single Post và Page trước
//     add_rewrite_rule('^category/(.+?)/page/?([0-9]{1,})/?$', 'index.php?category_name=$matches[1]&paged=$matches[2]', 'top');
//     add_rewrite_rule('^category/(.+?)/?$', 'index.php?category_name=$matches[1]', 'top');
// }, 10);

function thinh_thang_setup_theme() {
    register_nav_menus(array(
        'primary-menu' => 'Menu chính Header', // ID là primary-menu
    ));
    // Hỗ trợ ảnh đại diện cho bài viết (để làm phần sản phẩm sau này)
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'thinh_thang_setup_theme');

function thinh_thang_enqueue_assets() {
    // 1. Nạp Tailwind CSS (Dùng CDN như file cũ của bạn)
    wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false);

    // 2. Nạp Font Awesome (Link CSS bạn đang dùng)
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css', array(), '4.7.0');

    wp_enqueue_style('tailwind-style', get_template_directory_uri() . '/style.css');

    // 4. Nạp file JS xử lý menu, nút scroll (nếu bạn đã tách ra file riêng)
    wp_enqueue_script('global-js', get_template_directory_uri() . '/assets/js/global.js', array(), '1.0', true);
}

// Lệnh hook để WordPress thực thi hàm trên khi load trang
add_action('wp_enqueue_scripts', 'thinh_thang_enqueue_assets');


