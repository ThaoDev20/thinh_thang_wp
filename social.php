<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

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
</body>

</html>