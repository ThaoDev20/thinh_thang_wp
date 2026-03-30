<?php get_header(); ?>

<div class="bg-white min-h-screen">
    <nav class="border-b border-gray-400">
        <div class="container mx-auto px-4 py-2">
            <ol class="flex items-center space-x-2 text-sm text-gray-600">
                <li>
                    <a href="/" class="hover:text-red-600">
                        <i class="fa fa-home text-lg !text-[18px]"></i>
                    </a>
                </li>
                <li class="text-gray-400"><i class="fa fa-angle-right"></i></li>
                <li>
                    <a href="#" class="hover:text-red-600 text-lg">Thiết kế kiến trúc</a>
                </li>
                <li class="text-gray-400"><i class="fa fa-angle-right"></i></li>
                <li class="font-medium text-gray-900 text-lg"><?php single_cat_title(); ?></li>
            </ol>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <header class="mb-8 pb-6">
            <h1 class="text-2xl font-bold text-gray-900 uppercase mb-4 border-b border-gray-400"><?php single_cat_title(); ?></h1>

            <?php
            $desc = category_description();
            if (!empty($desc)) :
                // 1. Tách nội dung văn bản thuần
                $text_content = preg_replace('/\[(tags|links)\].*?\[\/\1\]/s', '', $desc);
            ?>
                <div class="text-gray-700 text-base leading-relaxed mb-6">
                    <?php echo $text_content; ?>
                </div>

                <?php
                // 2. XỬ LÝ TAGS (Dạng ô vuông lọc)
                if (preg_match('/\[tags\](.*?)\[\/tags\]/s', $desc, $matches_tags)) :
                    $tags_list = explode(',', $matches_tags[1]);
                ?>
                    <div class="flex flex-wrap gap-2 items-center mb-4">
                        <?php foreach ($tags_list as $tag) :
                            $tag = trim($tag);
                            if (empty($tag)) continue;
                        ?>
                            <a href="?s=<?php echo urlencode($tag); ?>"
                                class="px-3 py-1 text-[13px] border border-gray-300 text-[#0066cc] hover:border-red-600 hover:text-red-600 transition-all bg-white leading-6">
                                <?php echo $tag; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php
                // 3. XỬ LÝ LINKS (Dạng chữ có gạch chân đỏ - Giống ảnh 7ad2fe)
                if (preg_match('/\[links\](.*?)\[\/links\]/s', $desc, $matches_links)) :
                    $links_list = explode(',', $matches_links[1]);

                    // Lấy slug của trang hiện tại để so sánh
                    global $wp;
                    $current_slug = add_query_arg(array(), $wp->request);
                    $current_slug = '/' . trim($current_slug, '/') . '/';
                ?>
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                        <?php foreach ($links_list as $item) :
                            $parts = explode('|', $item);
                            $name = trim($parts[0]);
                            $url = isset($parts[1]) ? trim($parts[1]) : '#';
                            if (empty($name)) continue;

                            // So sánh URL điền vào với slug hiện tại
                            // Nó sẽ khớp nếu Hào điền /thiet-ke-nha-pho/ hoặc /mau-nha-mai-nhat/
                            $is_active = (trim($url, '/') == trim($current_slug, '/'));
                        ?>
                            <a href="<?php echo $url; ?>"
                                class="text-[15px] <?php echo $is_active ? 'text-red-600 border-b-2 border-red-600 font-bold' : 'text-blue-700 hover:text-red-600 border-b-2 border-transparent hover:border-red-600'; ?> pb-1 transition-all">
                                <?php echo $name; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <div class="group flex flex-col bg-white border border-transparent  transition-all">
                        <a href="<?php the_permalink(); ?>" class="relative overflow-hidden aspect-[4/3]">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('large', ['class' => 'w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500 rounded-lg']);
                            }
                            ?>
                        </a>

                        <div class="py-3 flex flex-col flex-grow">
                            <h3 class="text-lg font-semibold text-gray-800 line-clamp-2 mb-3 h-11 group-hover:text-red-600">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>

                            <div class="space-y-1 text-[13px] text-gray-600 mt-auto">
                                <div class="flex border-b border-dotted border-gray-300 pb-1">
                                    <span class="w-24 shrink-0 font-medium">Diện tích</span>
                                    <span class="text-gray-400 mr-2">:</span>
                                    <span class="text-gray-900"><?php the_field('dien_tich'); ?> m2</span>
                                </div>
                                <div class="flex border-b border-dotted border-gray-300 pb-1">
                                    <span class="w-24 shrink-0 font-medium">Mức đầu tư</span>
                                    <span class="text-gray-400 mr-2">:</span>
                                    <span class="text-gray-900"><?php the_field('muc_dau_tu'); ?></span>
                                </div>
                                <div class="flex border-b border-dotted border-gray-300 pb-1">
                                    <span class="w-24 shrink-0 font-medium">Địa chỉ</span>
                                    <span class="text-gray-400 mr-2">:</span>
                                    <span class="text-gray-900 line-clamp-1"><?php the_field('dia_chi'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
        <div class="flex justify-center mt-12 mb-8">
            <nav class="flex items-center space-x-2" aria-label="Pagination">
                <?php
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

                $links = paginate_links(array(
                    'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                    'format'    => '?paged=%#%',
                    'current'   => max(1, $paged),
                    'total'     => $wp_query->max_num_pages,
                    'prev_text' => '<i class="fa fa-angle-left"></i>',
                    'next_text' => '<i class="fa fa-angle-right"></i>',
                    'type'      => 'array',
                ));

                if ($links) :
                    foreach ($links as $link) :
                        if (strpos($link, 'current') !== false) {
                            echo '<span class="z-10 bg-red-600 border-red-600 text-white relative inline-flex items-center justify-center w-10 h-10 text-sm font-bold border">' . strip_tags($link) . '</span>';
                        } else {
                            preg_match('/href="([^"]+)"/', $link, $matches);
                            $href = $matches[1] ?? '#';
                            $label = strip_tags($link, '<i>');

                            echo '<a href="' . $href . '" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 hover:text-red-600 relative inline-flex items-center justify-center w-10 h-10 text-sm font-medium border transition-colors">' . $label . '</a>';
                        }
                    endforeach;
                endif;
                ?>
            </nav>
        </div>


    </main>
</div>
<?php get_footer(); ?>