<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<?php wp_footer(); ?>

<body>
        <div class="fixed right-4 top-1/2 -translate-y-1/2 z-[99] flex flex-col gap-3">

        <a href="/" id="home-button"
            class="group relative hidden w-12 h-12 rounded-full bg-red-600 border-2 border-white items-center justify-center shadow-xl hover:scale-110 transition-transform duration-200">
            <i class="fa fa-home text-white !text-2xl"></i>
            <span
                class="absolute right-full mr-3 px-2 py-1 bg-black/70 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Về Trang chủ
            </span>
        </a>

        <a href="https://www.facebook.com/profile.php?id=61576260584096" target="_blank"
            class="group relative w-12 h-12 rounded-full bg-[#005bb8] border-2 border-white flex items-center justify-center shadow-xl hover:scale-110 transition-transform duration-200">
            <i class="fa fa-facebook text-[#ffde00] text-2xl font-bold"></i>
            <span
                class="absolute right-full mr-3 px-2 py-1 bg-black/70 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Fanpage Facebook
            </span>
        </a>

        <a href="https://zalo.me/0364688836" target="_blank"
            class="group relative w-12 h-12 rounded-full bg-[#37b1ea] border-2 border-white flex items-center justify-center shadow-xl hover:scale-110 transition-transform duration-200">
            <span class="text-white text-[13px] font-medium leading-none">Zalo</span>
            <span
                class="absolute right-full mr-3 px-2 py-1 bg-black/70 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Chat Zalo ngay
            </span>
        </a>

        <a href="https://www.facebook.com/TNK17052k" target="_blank"
            class="group relative w-12 h-12 rounded-full bg-[#2a2a2a] border-2 border-white flex items-center justify-center shadow-xl hover:scale-110 transition-transform duration-200">
            <i class="fa fa-paper-plane text-[#ffde00] text-xl"></i>
            <span
                class="absolute right-full mr-3 px-2 py-1 bg-black/70 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Nhắn tin cá nhân
            </span>
        </a>

        <a href="tel:0364688836"
            class="group relative w-12 h-12 rounded-full bg-[#2a2a2a] border-2 border-white flex items-center justify-center shadow-xl hover:scale-110 transition-transform duration-200">
            <i class="fa fa-phone text-[#23e018] !text-2xl animate-bounce"></i>
            <span
                class="absolute right-full mr-3 px-2 py-1 bg-black/70 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Hotline: 0364.688.836
            </span>
        </a>

        <button id="scroll-to-top"
            class="group relative w-12 h-12 rounded-full bg-[#d07b06] border-2 border-white flex items-center justify-center shadow-xl opacity-0 invisible hover:scale-110 transition-all duration-300">
            <i class="fa fa-arrow-up text-[#ffde00] text-2xl"></i>
            <span
                class="absolute right-full mr-3 px-2 py-1 bg-black/70 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                Lên đầu trang
            </span>
        </button>
    </div>
    <div id="footer-container" class="bg-[#1a1a1a] text-gray-300 py-10">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap md:flex-nowrap gap-8">

                <div class="w-full md:w-1/2">
                    <div class="space-y-3">
                        <h3 class="text-[20px] md:text-[22px] font-bold text-[#ffd700] uppercase mb-4 leading-tight">
                            Công ty cổ phần Tư Vấn Thiết Kế Kiến Trúc và Xây Dựng Thịnh Thắng
                        </h3>
                        <p class="flex items-start gap-2">
                            <em class="fa fa-compass mt-1 text-red-600"></em>
                            <span>MST: </span>
                        </p>
                        <p class="flex items-start gap-2">
                            <em class="fa fa-map-marker mt-1 text-red-600"></em>
                            <span>VPGD: <a
                                    href="https://www.google.com/maps/place/20%C2%B051'52.8%22N+105%C2%B052'27.1%22E/@20.864666,105.874189,17z/data=!3m1!4b1!4m4!3m3!8m2!3d20.864666!4d105.874189?entry=ttu&g_ep=EgoyMDI2MDMyNC4wIKXMDSoASAFQAw%3D%3D"
                                    target="_blank" class="hover:text-white transition-colors">Số 6 - Đinh Tiên Hoàng -
                                    Hà Hồi - Thường Tín - Hà Nội</a></span>
                        </p>
                        <p class="flex items-center gap-2">
                            <em class="fa fa-phone text-red-600"></em>
                            <span>Hotline: <span class="font-bold text-white">0364.688.836</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <em class="fa fa-envelope text-red-600"></em>
                            <span>Email: </span>
                        </p>
                        <div class="pt-4 border-t border-gray-700 mt-4 italic text-sm">
                            <p>Bản quyền nội dung Website được chứng nhận bởi DMCA Hoa Kỳ!</p>
                        </div>
                    </div>
                </div>

                <div id="facebook_web" class="w-full md:w-1/2">
                    <h3 class="text-[20px] font-bold text-white uppercase mb-4 md:text-right">
                        Fanpage Kiến Trúc Thịnh Thắng
                    </h3>
                    <div class="flex md:justify-end">
                        <iframe class="rounded-md shadow-lg w-full max-w-[400px]"
                            src="//www.facebook.com/plugins/likebox.php?href=https://www.facebook.com/profile.php?id=61576260584096&&amp;width=395&amp;height=300&amp;show_faces=true&amp;colorscheme=light&amp;stream=false&amp;border_color=%23ffffff&amp;header=false"
                            scrolling="no" frameborder="0"
                            style="overflow:hidden; height:130px; background-color: white;" allowtransparency="true">
                        </iframe>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>