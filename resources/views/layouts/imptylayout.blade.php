<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Donation</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard"
    />
    <!--end::Primary Meta Tags-->
    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
    />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
      integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg="
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI="
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../../dist/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />
    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
 
  
      
      <!--end::Sidebar-->
      <!--begin::App Main-->
      
      
        <!--begin::App Content-->
        @yield('content')
        <!--end::App Content-->
      
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">@lang('word.anything_you_want')</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          @lang('word.copyright_copyright_2025_2026_nbsp')
          <a href="#" class="text-decoration-none">APSA</a>.
        </strong>
        @lang('word.all_rights_reserved')
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
      integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ="
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
      integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../../dist/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->
    <!-- OPTIONAL SCRIPTS -->
    <!-- sortablejs -->
    <script
      src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
      integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ="
      crossorigin="anonymous"
    ></script>
   
    <!-- apexcharts -->
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>
   
    <!-- jsvectormap -->
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
      integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y="
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
      integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY="
      crossorigin="anonymous"
    ></script>
<script src="//unpkg.com/alpinejs" defer></script>
<style>
    .fade-message {
        transition: opacity 1s ease; /* smooth fade in/out */
    }
</style>

<script>
    setTimeout(() => {
        document.querySelectorAll('.fade-message').forEach(el => {
            el.style.opacity = '0';   // start fade
            setTimeout(() => el.remove(), 2000); // remove after 1s
        });
    }, 4000); // wait 3s before starting fade
</script>
{{-- show password  --}}
<script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#passwordInput');
    const passwordConfirmInput = document.querySelector('#passwordConfirmInput');
    const toggleIcon = document.querySelector('#toggleIcon');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        passwordConfirmInput.setAttribute('type', type);

        // Switch icon
        if (type === 'password') {
            toggleIcon.classList.remove('bi-eye-slash');
            toggleIcon.classList.add('bi-eye');
        } else {
            toggleIcon.classList.remove('bi-eye');
            toggleIcon.classList.add('bi-eye-slash');
        }
    });
</script>
{{-- end show password --}}
{{-- ---------------------------------------- --}}
{{-- phone number spliter --}}
<script>
    const phoneInput = document.querySelector('#phone_num');

    phoneInput.addEventListener('input', function () {
        // remove non-digits
        let value = this.value.replace(/\D/g, '');

        // ✅ remove leading zero
        if (value.startsWith('0')) {
            value = value.substring(1);
        }

        // format as 3-3-4 (XXX-XXX-XXXX)
        if (value.length > 3 && value.length <= 6) {
            value = value.slice(0,3) + '-' + value.slice(3);
        } else if (value.length > 6) {
            value = value.slice(0,3) + '-' + value.slice(3,6) + '-' + value.slice(6,10);
        }

        this.value = value;
    });
</script>
{{-- end phone number spliter --}}
    {{-- dark mode --}}
     <script>
       (() => {
           "use strict";

           const storedTheme = localStorage.getItem("theme");

           const getPreferredTheme = () => {
               if (storedTheme) {
                   return storedTheme;
               }

               return window.matchMedia("(prefers-color-scheme: dark)").matches ?
                   "dark" :
                   "light";
           };

           const setTheme = function(theme) {
               if (
                   theme === "auto" &&
                   window.matchMedia("(prefers-color-scheme: dark)").matches
               ) {
                   document.documentElement.setAttribute("data-bs-theme", "dark");
               } else {
                   document.documentElement.setAttribute("data-bs-theme", theme);
               }
           };

           setTheme(getPreferredTheme());

           const showActiveTheme = (theme, focus = false) => {
               const themeSwitcher = document.querySelector("#bd-theme");

               if (!themeSwitcher) {
                   return;
               }

               const themeSwitcherText = document.querySelector("#bd-theme-text");
               const activeThemeIcon = document.querySelector(".theme-icon-active i");
               const btnToActive = document.querySelector(
                   `[data-bs-theme-value="${theme}"]`
               );
               const svgOfActiveBtn = btnToActive.querySelector("i").getAttribute("class");

               for (const element of document.querySelectorAll("[data-bs-theme-value]")) {
                   element.classList.remove("active");
                   element.setAttribute("aria-pressed", "false");
               }

               btnToActive.classList.add("active");
               btnToActive.setAttribute("aria-pressed", "true");
               activeThemeIcon.setAttribute("class", svgOfActiveBtn);
               const themeSwitcherLabel = `${themeSwitcherText.textContent} (${btnToActive.dataset.bsThemeValue})`;
               themeSwitcher.setAttribute("aria-label", themeSwitcherLabel);

               if (focus) {
                   themeSwitcher.focus();
               }
           };

           window
               .matchMedia("(prefers-color-scheme: dark)")
               .addEventListener("change", () => {
                   if (storedTheme !== "light" || storedTheme !== "dark") {
                       setTheme(getPreferredTheme());
                   }
               });

           window.addEventListener("DOMContentLoaded", () => {
               showActiveTheme(getPreferredTheme());

               for (const toggle of document.querySelectorAll("[data-bs-theme-value]")) {
                   toggle.addEventListener("click", () => {
                       const theme = toggle.getAttribute("data-bs-theme-value");
                       localStorage.setItem("theme", theme);
                       setTheme(theme);
                       showActiveTheme(theme, true);
                   });
               }
           });
       })();
   </Script>
    {{-- end Dark mode --}}
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
