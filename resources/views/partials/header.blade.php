@php
// Menu luôn lấy từ config
$nav = config('site.nav') ?? [];

// Helper nhỏ: active theo PATH hiện tại (không tính hash)
$isActivePath = function (string $href): bool {
$path = parse_url($href, PHP_URL_PATH) ?? '/';
$path = $path === '' ? '/' : $path;
// so khớp /gioi-thieu, /thu-ngo, /ho-so-nang-luc, /
return $path === '/' ? request()->is('/') : request()->is(ltrim($path, '/').'*');
};
@endphp

<header id="siteHeader" class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-neutral-200/80 transition-shadow duration-300">
    <div class="mx-auto max-w-7xl px-3 sm:px-4">
        <div class="min-h-16 py-2 flex items-center gap-3 sm:gap-4">

            {{-- Logo + Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 min-w-0">
                <img
                    src="{{ asset('images/vinaplogo.png') }}"
                    onerror="this.onerror=null;this.src='https://vinap.vn/image/data/logo.png';"
                    alt="VINAP" class="h-9 w-9 sm:h-10 sm:w-10 object-contain shrink-0"
                    width="40" height="40" fetchpriority="high" />
                <div class="leading-tight min-w-0 max-w-[15rem] sm:max-w-[24rem] xl:max-w-[22rem] 2xl:max-w-none">
                    <div class="font-semibold text-neutral-900 text-[13px] sm:text-base 2xl:whitespace-nowrap">
                        Công ty CP Thẩm định giá &amp; Tư vấn đầu tư Việt Nam
                    </div>
                    <div class="hidden sm:block text-[11px] sm:text-xs text-neutral-500 truncate">
                        CHUYÊN NGHIỆP - MINH BẠCH - CHÍNH XÁC - KHÁCH QUAN
                    </div>
                </div>
            </a>

            {{-- Nav (desktop) --}}
            <nav class="ml-auto 2xl:ml-6 hidden xl:flex items-center gap-4 2xl:gap-5">
                @foreach($nav as $item)
                @php
                $active = $isActivePath($item['href']);
                @endphp
                <a href="{{ $item['href'] }}"
                    class="relative px-1 py-2 text-sm text-neutral-700 hover:text-brand transition-colors
                    after:absolute after:left-0 after:-bottom-1 after:h-0.5 after:bg-brand after:w-0
                    after:transition-[width] after:duration-300 hover:after:w-full
                    data-[active=true]:text-brand data-[active=true]:font-semibold
                    data-[active=true]:after:w-full whitespace-nowrap"
                    @if($active) aria-current="page" data-active="true" @endif>
                    {{ $item['label'] }}
                </a>
                @endforeach
            </nav>

            {{-- Search --}}
            <div class="ml-auto hidden 2xl:block">
                <input type="search" placeholder="Tìm kiếm…"
                    class="h-9 w-56 rounded-xl border border-neutral-200 px-3 text-sm
                      focus:outline-none focus:ring-2 focus:ring-brand/30">
            </div>

            {{-- Mobile menu button --}}
            <button class="ml-auto xl:hidden p-2.5 rounded-md border border-neutral-200 shrink-0"
                data-toggle="mobile-nav" aria-label="Mở menu" aria-controls="mobile-nav" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile nav --}}
    <div id="mobile-nav" class="xl:hidden hidden border-t border-neutral-200 bg-white max-h-[calc(100vh-4rem)] overflow-y-auto">
        <div class="max-w-7xl mx-auto px-3 py-2 grid gap-1">
            @foreach($nav as $item)
            @php $active = $isActivePath($item['href']); @endphp
            <a href="{{ $item['href'] }}"
                class="px-3 py-3 rounded-md text-[15px] hover:bg-neutral-50
                  data-[active=true]:text-brand data-[active=true]:font-semibold"
                @if($active) aria-current="page" data-active="true" @endif>{{ $item['label'] }}</a>
            @endforeach

            {{-- Liên hệ nhanh trong menu mobile --}}
            <div class="mt-2 mb-1 grid grid-cols-2 gap-2 border-t border-neutral-100 pt-3">
                <a href="tel:+84917168816"
                   class="flex items-center justify-center gap-2 rounded-xl bg-brand px-3 py-3 text-sm font-semibold text-white">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 0 1 2-2h3.28a1 1 0 0 1 .95.68l1.5 4.49a1 1 0 0 1-.5 1.21l-2.26 1.13a11 11 0 0 0 5.52 5.52l1.13-2.26a1 1 0 0 1 1.21-.5l4.49 1.5a1 1 0 0 1 .68.95V19a2 2 0 0 1-2 2h-1C9.72 21 3 14.28 3 6V5z"/></svg>
                    0917 168 816
                </a>
                <a href="/lien-he"
                   class="flex items-center justify-center gap-2 rounded-xl border border-neutral-200 px-3 py-3 text-sm font-semibold text-neutral-800">
                    Gửi yêu cầu
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    // Toggle menu mobile
    document.addEventListener('click', (e) => {
        const menu = document.getElementById('mobile-nav');
        const btn = e.target.closest('[data-toggle="mobile-nav"]');
        if (btn) {
            const open = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', String(open));
            return;
        }
        // Chọn một mục trong menu mobile → đóng menu
        if (e.target.closest('#mobile-nav a')) {
            menu.classList.add('hidden');
            document.querySelector('[data-toggle="mobile-nav"]')?.setAttribute('aria-expanded', 'false');
        }
    });

    // Đánh dấu active cho các link anchor (#section) trên cùng trang (home)
    (function() {
        const wrap = document.querySelector('header');
        if (!wrap) return;

        const links = wrap.querySelectorAll('nav a, #mobile-nav a');

        // Hàm set active bằng data-attr (không đè active server-side nếu khác route)
        const setActive = (el) => {
            links.forEach(a => a.dataset.active = 'false');
            if (el) el.dataset.active = 'true';
        };

        // Khi click link: nếu cùng pathname (chỉ đổi hash) -> set active ngay
        links.forEach(a => {
            a.addEventListener('click', (e) => {
                try {
                    const url = new URL(a.href);
                    const samePath = (url.pathname === location.pathname);
                    if (samePath) {
                        // Cho cảm giác "chọn mục này" ngay; khi sang route khác, server sẽ set lại
                        setActive(a);
                    }
                } catch (_) {}
            });
        });

        // Khi load trang: nếu có hash và có link trùng origin+path+hash -> set active
        window.addEventListener('DOMContentLoaded', () => {
            const current = Array.from(links).find(a => {
                try {
                    const u = new URL(a.href);
                    return (u.pathname === location.pathname) && (u.hash === location.hash);
                } catch (_) {
                    return false;
                }
            });
            if (current) setActive(current);
        });
    })();
</script>