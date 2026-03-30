document.addEventListener("DOMContentLoaded", function () {
  // 1. Logic ẩn/hiện nút Home
  // Trong WordPress, chúng ta kiểm tra class 'home' ở thẻ <body>
  const homeButton = document.getElementById("home-button");
  if (document.body.classList.contains("home")) {
    homeButton.classList.add("hidden");
  } else {
    homeButton.classList.remove("hidden");
    homeButton.style.display = "flex";
  }

  // 2. Khởi tạo Mobile Menu (Thay cho initMobileMenu cũ)
  const menuBtn = document.getElementById("mobile-menu-button");
  const menuOverlay = document.getElementById("mobile-menu-overlay");
  const closeBtn = document.getElementById("close-menu");

  if (menuBtn && menuOverlay) {
    menuBtn.addEventListener("click", () => {
      menuOverlay.classList.remove("hidden");
      // Thêm logic mở drawer nếu cần
    });

    if (closeBtn) {
      closeBtn.addEventListener("click", () => {
        menuOverlay.classList.add("hidden");
      });
    }
  }

  // 3. Logic Scroll to top (Floating Actions)
  const scrollToTopBtn = document.getElementById("scroll-to-top");
  window.addEventListener("scroll", () => {
    if (window.pageYOffset > 300) {
      if (scrollToTopBtn) {
        scrollToTopBtn.style.opacity = "1";
        scrollToTopBtn.style.visibility = "visible";
      }
    } else {
      if (scrollToTopBtn) {
        scrollToTopBtn.style.opacity = "0";
        scrollToTopBtn.style.visibility = "hidden";
      }
    }
  });
});
