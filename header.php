<header class="bg-white shadow-md py-4">
    <div class="container mx-auto px-4 flex items-center justify-between">


        <div
            class="flex-shrink-0 cursor-pointer absolute left-1/2 -translate-x-1/2 lg:static lg:left-0 lg:translate-x-0">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/home/logo.jpg" alt="Logo" class="h-20 w-auto">
            </a>
        </div>


        <nav class="hidden md:block flex-grow px-10">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary-menu',
                'container'      => 'div',
                'container_id'   => 'mega-menu-wrap-primary-menu',
                'menu_id'        => 'mega-menu-primary-menu',
                'fallback_cb'    => '__return_false',
            ));
            ?>
        </nav>

        <div class="hidden lg:block">
            <a href="tel:0364688836"><strong class="text-yellow-500 text-lg"><i
                        class="fa fa-phone-square mr-2 "></i>Hotline:
                    0364.688.836</strong></a>
        </div>

    </div>
</header>

<?php wp_head(); ?>