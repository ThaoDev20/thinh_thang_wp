<?php get_header(); ?>

<div class="flex flex-col min-h-screen bg-gray-100">
    
    <main class="flex-grow container mx-auto px-4 py-8">
        <nav class="text-sm text-gray-500 mb-4">
            Home > Thiết kế kiến trúc > <span class="text-red-600 font-bold"><?php single_cat_title(); ?></span>
        </nav>

        <div class="bg-white shadow-sm rounded-lg overflow-hidden p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-6"><?php the_title(); ?></h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-4">
                    <div class="rounded-md overflow-hidden shadow-md">
                        <?php the_post_thumbnail('full', ['class' => 'w-full h-auto object-cover']); ?>
                    </div>
                    <div class="prose max-w-none text-gray-700 leading-relaxed">
                        <?php the_content(); ?>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-red-50 p-5 rounded-lg border-l-4 border-red-600 sticky top-4">
                        <h3 class="text-lg font-bold text-red-700 mb-4 uppercase">Thông tin dự án</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between border-b border-red-100 pb-2">
                                <span class="text-gray-600">Diện tích:</span>
                                <span class="font-semibold text-gray-900"><?php the_field('dien_tich'); ?> m2</span>
                            </div>
                            <div class="flex justify-between border-b border-red-100 pb-2">
                                <span class="text-gray-600">Mức đầu tư:</span>
                                <span class="font-semibold text-gray-900"><?php the_field('muc_dau_tu'); ?></span>
                            </div>
                            <div class="flex justify-between border-b border-red-100 pb-2">
                                <span class="text-gray-600">Địa chỉ:</span>
                                <span class="font-semibold text-gray-900"><?php the_field('dia_chi'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</div>

<?php get_footer(); ?>