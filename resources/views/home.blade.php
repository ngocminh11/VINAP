@extends('layouts.main')
@section('title','VINAP • Trang chủ')
@php
$topServiceCards = config('site.home.topServiceCards');
$assetItems = config('site.home.assetItems') ?? [];
@endphp
@section('content')

{{-- LOGO BACKGROUND --}}
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none -z-10">
        <img src="{{ asset('images/vinaplogo.png') }}"
             class="w-[280px] md:w-[600px] lg:w-[800px] opacity-[0.08] mix-blend-multiply select-none"
             alt="">
    </div>

@php
// Placeholder SVG nếu thiếu ảnh
$PH = 'data:image/svg+xml;utf8,' . rawurlencode('
<svg xmlns="http://www.w3.org/2000/svg" width="1600" height="500">
    <rect width="100%" height="100%" fill="#f1f5f9" />
    <rect x="1" y="1" width="1598" height="498" fill="none" stroke="#e2e8f0" />
    <text x="50%" y="50%" font-size="42" text-anchor="middle" dominant-baseline="middle"
        font-family="Inter,Arial" fill="#94a3b8">Image here (banner)</text>
</svg>');

// Helper: có src thì dùng, không có thì dùng placeholder
$imgSrc = function ($src) use ($PH) {
return isset($src) && trim((string)$src) !== '' ? $src : $PH;
};

// Ảnh banner: tự nhận public/images/Banner/banner1..10 (.jpg/.jpeg/.png/.webp)
$banners = collect(range(1, 10))
    ->map(function ($i) {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $p = "images/Banner/banner{$i}.{$ext}";
            if (file_exists(public_path($p))) return asset($p);
        }
        return null;
    })
    ->filter()
    ->values()
    ->toArray();

// Chú thích cho từng ảnh banner (theo thứ tự banner1, banner2…). Ảnh không có chú thích thì chỉ hiện ảnh.
$bannerCaptions = [
    [
        'kicker' => 'VPC Asia Pacific',
        // \u{00A0} = khoảng trắng không ngắt dòng → "Châu Á – Thái Bình Dương" luôn nằm chung một dòng
        'title'  => "Thành viên mạng lưới thẩm định giá Châu\u{00A0}Á\u{00A0}–\u{00A0}Thái\u{00A0}Bình\u{00A0}Dương",
        'desc'   => 'Kết nối dữ liệu và chuyên gia quốc tế cho từng báo cáo thẩm định.',
        'cta'    => ['label' => 'Tìm hiểu thêm', 'href' => '/linh-vuc/vpc'],
    ],
];

$slides = [];
foreach ($banners as $i => $img) {
    $slides[] = array_merge(['img' => $img], $bannerCaptions[$i] ?? []);
}

// Slide thiết kế (nền màu thương hiệu) – luôn có, để slider đủ nội dung kể cả khi mới có 1 ảnh
$slides = array_merge($slides, [
    [
        'img'    => null,
        'theme'  => 'from-[#0b5f58] via-[#118A7E] to-[#0e7490]',
        'icon'   => 'chart',
        'kicker' => 'Thẩm định giá',
        'title'  => 'Bất động sản, động sản & giá trị doanh nghiệp',
        'desc'   => 'Đúng chuẩn mực thẩm định giá Việt Nam – khách quan, minh bạch, đúng tiến độ.',
        'cta'    => ['label' => 'Xem dịch vụ', 'href' => '/valuation'],
    ],
    [
        'img'    => null,
        'theme'  => 'from-[#0f2a4a] via-[#0c4a6e] to-[#075985]',
        'icon'   => 'gavel',
        'kicker' => 'Đấu giá tài sản',
        'title'  => 'Đấu giá BĐS & tài sản công khai, đúng pháp luật',
        'desc'   => 'Hồ sơ pháp lý đầy đủ, quy trình rõ ràng, hỗ trợ khách hàng tham gia nhanh chóng.',
        'cta'    => ['label' => 'Biểu phí đấu giá', 'href' => '/auction'],
    ],
    [
        'img'    => null,
        'theme'  => 'from-[#3b2a0a] via-[#92400e] to-[#b45309]',
        'icon'   => 'idea',
        'kicker' => 'Tư vấn đầu tư',
        'title'  => 'Phân tích khả thi & chiến lược đầu tư bất động sản',
        'desc'   => 'Đồng hành từ nghiên cứu thị trường đến chuyển nhượng dự án.',
        'cta'    => ['label' => 'Nhận tư vấn', 'href' => '/investment-consulting'],
    ],
]);
@endphp

{{-- ================= HERO FULL WIDTH ================= --}}
<section class="relative">
    {{-- SLIDER: khung theo tỉ lệ cố định (4:3 → 16:9 → 21:9); các slide chồng lên nhau và chuyển bằng fade --}}
    <div id="heroSlider"
        class="relative w-full overflow-hidden rounded-2xl md:rounded-3xl bg-slate-900 shadow-soft
               aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/9] lg:max-h-[560px] outline-none"
        role="region" aria-roledescription="carousel" aria-label="Banner VINAP" tabindex="0"
        style="--hero-dur: 5500ms">

        @foreach($slides as $i => $s)
        <div class="hero-slide {{ $i === 0 ? 'is-active' : '' }}" data-slide
             role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ count($slides) }}"
             aria-hidden="{{ $i === 0 ? 'false' : 'true' }}">

            @if($s['img'])
                <img src="{{ $s['img'] }}" alt="{{ $s['title'] ?? 'VINAP banner ' . ($i + 1) }}"
                     class="hero-slide-img absolute inset-0 w-full h-full object-cover object-[center_35%]"
                     loading="{{ $i === 0 ? 'eager' : 'lazy' }}" fetchpriority="{{ $i === 0 ? 'high' : 'auto' }}">
                @if(!empty($s['title']))
                <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/40 to-transparent"></div>
                @endif
            @else
                {{-- Slide thiết kế: nền gradient + hoạ tiết + icon lớn --}}
                <div class="hero-slide-img absolute inset-0 bg-gradient-to-br {{ $s['theme'] }}"></div>
                <div class="absolute inset-0 opacity-[0.12] hero-grid"></div>
                <div class="absolute -right-16 -top-16 h-72 w-72 md:h-[28rem] md:w-[28rem] rounded-full bg-white/10 blur-2xl"></div>
                <div class="hero-icon absolute right-[6%] top-1/2 -translate-y-[60%] hidden sm:flex items-center justify-center
                            h-40 w-40 md:h-56 md:w-56 lg:h-64 lg:w-64 rounded-[2.5rem] bg-white/10 ring-1 ring-white/20 backdrop-blur-sm text-white/90">
                    @if($s['icon'] === 'chart')
                        <svg viewBox="0 0 24 24" class="w-1/2 h-1/2" fill="none" stroke="currentColor" stroke-width="1.1"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18M7 16v-5m5 5V8m5 8V5M5 8l2-2 4 3 6-5 2 2"/></svg>
                    @elseif($s['icon'] === 'gavel')
                        <svg viewBox="0 0 24 24" class="w-1/2 h-1/2" fill="none" stroke="currentColor" stroke-width="1.1"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M8 21h8M4 7h16M12 3l-1 4h2zM6.5 7 3 14a3.5 3.5 0 0 0 7 0L6.5 7zm11 0L14 14a3.5 3.5 0 0 0 7 0l-3.5-7z"/></svg>
                    @else
                        <svg viewBox="0 0 24 24" class="w-1/2 h-1/2" fill="none" stroke="currentColor" stroke-width="1.1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/></svg>
                    @endif
                </div>
            @endif

            @if(!empty($s['title']))
            <div class="relative h-full flex items-center">
                {{-- pb chừa chỗ cho thanh điều khiển ở đáy --}}
                <div class="hero-caption w-full max-w-[36rem] lg:max-w-[46rem] px-5 sm:px-10 md:px-14 pb-10 sm:pb-12 md:pb-16 text-white">
                    <p class="hc-1 inline-flex items-center gap-2 rounded-full bg-white/15 ring-1 ring-white/25 backdrop-blur px-3 py-1 text-[11px] sm:text-xs font-semibold uppercase tracking-[0.16em]">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>{{ $s['kicker'] }}
                    </p>
                    <h2 class="hc-2 mt-3 text-xl/snug sm:text-3xl/tight lg:text-[2.4rem]/[1.15] font-bold drop-shadow-sm">
                        {{ $s['title'] }}
                    </h2>
                    @if(!empty($s['desc']))
                    <p class="hc-3 mt-3 hidden sm:block text-sm md:text-base text-white/85 max-w-xl text-pretty">{{ $s['desc'] }}</p>
                    @endif
                    @if(!empty($s['cta']))
                    <a href="{{ $s['cta']['href'] }}" tabindex="{{ $i === 0 ? '0' : '-1' }}"
                       class="hc-4 mt-4 sm:mt-6 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 sm:px-5 sm:py-2.5 text-sm font-semibold text-slate-900 shadow-lg transition hover:gap-3 hover:bg-amber-50">
                        {{ $s['cta']['label'] }}
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                    @endif
                </div>
            </div>
            @endif
        </div>
        @endforeach

        @if(count($slides) > 1)
        {{-- Thanh điều khiển ở đáy banner --}}
        <div class="absolute inset-x-0 bottom-3 sm:bottom-5 md:bottom-7 z-20 px-5 sm:px-10 md:px-14
                    flex items-center justify-between gap-4">
            {{-- Thanh tiến trình từng slide (bấm để chuyển) --}}
            <div class="flex items-center gap-1.5 sm:gap-2">
                @foreach($slides as $i => $s)
                <button type="button" data-seg="{{ $i }}" aria-label="Tới slide {{ $i + 1 }}"
                        class="hero-seg group/seg relative h-6 flex items-center focus:outline-none">
                    <span class="block h-[3px] w-6 sm:w-10 md:w-12 rounded-full bg-white/35 overflow-hidden group-hover/seg:bg-white/60 transition">
                        <span class="hero-seg-fill block h-full w-0 rounded-full bg-white"></span>
                    </span>
                </button>
                @endforeach
                <span class="ml-2 hidden sm:inline text-xs font-medium tabular-nums text-white/80">
                    <span data-current>01</span> / {{ str_pad(count($slides), 2, '0', STR_PAD_LEFT) }}
                </span>
            </div>

            {{-- Nút mũi tên: hiện trên mọi kích thước màn hình --}}
            <div class="flex items-center gap-2">
                <button type="button" data-prev aria-label="Slide trước"
                    class="flex h-9 w-9 md:h-11 md:w-11 items-center justify-center rounded-full bg-white/15 ring-1 ring-white/30 backdrop-blur text-white transition hover:bg-white hover:text-slate-900 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <svg viewBox="0 0 24 24" class="h-4 w-4 md:h-5 md:w-5" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.5 19.5 8 12l7.5-7.5"/></svg>
                </button>
                <button type="button" data-next aria-label="Slide sau"
                    class="flex h-9 w-9 md:h-11 md:w-11 items-center justify-center rounded-full bg-white/15 ring-1 ring-white/30 backdrop-blur text-white transition hover:bg-white hover:text-slate-900 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <svg viewBox="0 0 24 24" class="h-4 w-4 md:h-5 md:w-5" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 4.5 16 12l-7.5 7.5"/></svg>
                </button>
            </div>
        </div>
        @endif
    </div>

    {{-- KHỐI GIỚI THIỆU: nằm dưới banner (không chồng lên), desktop chia 2 cột --}}
    <div class="mt-4 md:mt-6 bg-white rounded-2xl md:rounded-3xl ring-1 ring-neutral-200/70
                shadow-[0_20px_50px_rgba(15,23,42,0.06)]
                px-5 py-6 sm:px-8 sm:py-8 lg:px-12 lg:py-10
                grid lg:grid-cols-[1.1fr_1fr] gap-6 lg:gap-10 items-center">

        <div class="text-center lg:text-left">
            <p class="kicker">VINAP INSIGHTS</p>
            <h1 class="text-2xl/snug sm:text-3xl/snug lg:text-[2.4rem]/[1.2] font-bold mt-2 text-slate-900 text-balance">
                Thẩm định giá &amp; tư vấn đầu tư <span class="text-brand whitespace-nowrap">chuẩn dữ liệu</span>
            </h1>
            <p class="mt-3 text-neutral-600">Quyết định chắc tay, pháp lý vững, báo cáo rõ ràng.</p>

            <div class="mt-6 flex flex-wrap justify-center lg:justify-start gap-3">
                <a href="#services-psa" class="btn-primary">Xem dịch vụ</a>
                <a href="/ho-so-nang-luc" class="btn-ghost">Hồ sơ năng lực</a>
            </div>
        </div>

        <div class="grid grid-cols-3 divide-x divide-neutral-100 text-center
                    border-t border-neutral-100 pt-6 lg:border-t-0 lg:pt-0 lg:border-l lg:pl-8">
            <div class="px-1">
                <div class="text-2xl sm:text-3xl lg:text-4xl font-bold text-brand"><span class="counter" data-to="15">0</span>+</div>
                <div class="mt-1 text-[11px] sm:text-sm text-neutral-500 leading-snug">Năm kinh nghiệm</div>
            </div>
            <div class="px-1">
                <div class="text-2xl sm:text-3xl lg:text-4xl font-bold text-brand"><span class="counter" data-to="1200">0</span>+</div>
                <div class="mt-1 text-[11px] sm:text-sm text-neutral-500 leading-snug">Hồ sơ mỗi năm</div>
            </div>
            <div class="px-1">
                <div class="text-2xl sm:text-3xl lg:text-4xl font-bold text-brand"><span class="counter" data-to="98">0</span>%</div>
                <div class="mt-1 text-[11px] sm:text-sm text-neutral-500 leading-snug">Khách hàng quay lại</div>
            </div>
        </div>
    </div>
</section>

{{-- ================= CORE VALUES: sơ đồ trung tâm – vệ tinh + danh sách đánh số ================= --}}
@php
    $coreValues = [
        ['title' => 'Trung thực',     'desc' => 'Minh bạch, đúng hạn, đáng tin cậy.',  'color' => '#0ea5e9', 'tint' => '#e0f2fe', 'icon' => 'shield'],
        ['title' => 'Chất lượng cao', 'desc' => 'Tiêu chuẩn cao trong mọi sản phẩm.',  'color' => '#f59e0b', 'tint' => '#fef3c7', 'icon' => 'award'],
        ['title' => 'Đồng hành',      'desc' => 'Luôn sát cánh cùng khách hàng.',      'color' => '#10b981', 'tint' => '#d1fae5', 'icon' => 'users'],
        ['title' => 'Hợp tác',        'desc' => 'Phát triển bền vững với đối tác.',    'color' => '#f97316', 'tint' => '#ffedd5', 'icon' => 'handshake'],
    ];
    // Vị trí 4 vệ tinh trên vòng tròn (trên – phải – dưới – trái), tính theo % khung vuông
    $cvPos = [['50%', '14%'], ['86%', '50%'], ['50%', '86%'], ['14%', '50%']];
    // Chấm nối ở mép vòng tròn trung tâm (tâm bán kính 18%)
    $cvDot = [['50%', '32%'], ['68%', '50%'], ['50%', '68%'], ['32%', '50%']];
    $cvIcons = [
        'shield'    => '<path d="M12 3 5 6v5c0 4.5 3 8.4 7 10 4-1.6 7-5.5 7-10V6l-7-3z"/><path d="m9 12 2 2 4-4"/>',
        'award'     => '<circle cx="12" cy="9" r="6"/><path d="m8.6 13.9-1.6 7.1 5-3 5 3-1.6-7.1"/><path d="m9.8 9 1.5 1.5 2.9-3"/>',
        'users'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'handshake' => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
    ];
@endphp

<section id="coreValues" class="home-sec reveal-up">
    <div class="cv grid lg:grid-cols-2 lg:grid-rows-[auto_1fr] gap-x-16 gap-y-8 lg:gap-y-6 items-center" data-cv-root>

        {{-- TIÊU ĐỀ --}}
        <div class="text-center lg:text-left lg:col-start-2 lg:row-start-1 lg:self-end">
            <p class="kicker">Core values</p>
            <h2 class="mt-2 text-[1.625rem]/tight sm:text-[2rem]/tight md:text-4xl/tight font-bold text-[#0c4a6e]">
                Tại sao chọn VINAP?
            </h2>
            <span class="block w-14 h-1 rounded-full bg-amber-400 mt-4 mx-auto lg:mx-0"></span>
            <p class="mt-4 text-neutral-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                VINAP không chỉ cung cấp dịch vụ thẩm định giá, mà còn đảm bảo sự minh bạch,
                chính xác và đồng hành dài hạn trong mọi quyết định đầu tư.
            </p>
        </div>

        {{-- SƠ ĐỒ --}}
        <div class="lg:col-start-1 lg:row-start-1 lg:row-span-2">
            <div class="cv-diagram relative mx-auto w-full max-w-[21rem] sm:max-w-[26rem] lg:max-w-[30rem] aspect-square"
                 role="img" aria-label="Sơ đồ 4 giá trị cốt lõi của VINAP: Trung thực, Chất lượng cao, Đồng hành, Hợp tác">

                {{-- nền mờ --}}
                <div class="absolute inset-[6%] rounded-full bg-gradient-to-br from-sky-50 via-white to-emerald-50"></div>

                {{-- vòng nét đứt xoay chậm + chấm bay quanh quỹ đạo --}}
                <div class="cv-ring absolute inset-[14%] rounded-full border-2 border-dashed border-sky-200"></div>
                <div class="cv-orbit absolute inset-[14%]"><span class="cv-orbit-dot"></span></div>

                {{-- đường nối tâm → vệ tinh --}}
                <span class="absolute left-1/2 top-[14%] bottom-[14%] w-px -translate-x-1/2 bg-sky-200"></span>
                <span class="absolute top-1/2 left-[14%] right-[14%] h-px -translate-y-1/2 bg-sky-200"></span>

                {{-- vòng tròn trung tâm --}}
                <div class="absolute inset-[32%] rounded-full bg-gradient-to-br from-[#0c4a6e] to-[#0f2a4a]
                            shadow-[0_20px_45px_rgba(12,74,110,0.35)] ring-[6px] ring-white
                            flex flex-col items-center justify-center text-center text-white">
                    <span class="cv-hub-pulse absolute inset-0 rounded-full"></span>
                    <span class="text-[9px] sm:text-[11px] font-semibold tracking-[0.25em] text-sky-200">GIÁ TRỊ</span>
                    <span class="text-base sm:text-xl lg:text-2xl font-extrabold leading-tight tracking-wide">CỐT LÕI</span>
                    <span class="my-1 sm:my-1.5 h-0.5 w-6 sm:w-8 rounded-full bg-amber-400"></span>
                    <span class="text-[9px] sm:text-[11px] font-semibold tracking-[0.3em] text-white/70">VINAP</span>
                </div>

                {{-- chấm nối ở mép vòng tròn trung tâm --}}
                @foreach($cvDot as $k => [$x, $y])
                    <span class="cv-dot absolute h-3 w-3 sm:h-3.5 sm:w-3.5 -translate-x-1/2 -translate-y-1/2 rounded-full bg-white ring-2"
                          style="left: {{ $x }}; top: {{ $y }}; --c: {{ $coreValues[$k]['color'] }}" data-cv-dot="{{ $k }}"></span>
                @endforeach

                {{-- 4 vệ tinh --}}
                @foreach($coreValues as $k => $v)
                    <div class="absolute w-[23%] aspect-square -translate-x-1/2 -translate-y-1/2"
                         style="left: {{ $cvPos[$k][0] }}; top: {{ $cvPos[$k][1] }}">
                        <button type="button" class="cv-node group h-full w-full rounded-full bg-white
                                       shadow-[0_12px_30px_rgba(15,23,42,0.10)] ring-1 ring-neutral-200/70
                                       flex flex-col items-center justify-center gap-1 sm:gap-1.5 px-1"
                                style="--c: {{ $v['color'] }}; --t: {{ $v['tint'] }}; --d: {{ 150 + $k * 120 }}ms"
                                data-cv-node="{{ $k }}" aria-label="{{ $v['title'] }}: {{ $v['desc'] }}">
                            <span class="cv-icon flex h-8 w-8 sm:h-10 sm:w-10 lg:h-11 lg:w-11 items-center justify-center rounded-full">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor"
                                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $cvIcons[$v['icon']] !!}</svg>
                            </span>
                            <span class="hidden sm:block text-[9px] lg:text-[10px] font-bold uppercase tracking-wide text-slate-700 leading-tight text-center">
                                {{ $v['title'] }}
                            </span>
                            <span class="cv-num absolute -top-0.5 -right-0.5 sm:top-0.5 sm:right-0.5 flex h-5 w-5 sm:h-6 sm:w-6 items-center justify-center rounded-full text-[10px] sm:text-[11px] font-bold text-white ring-2 ring-white">
                                {{ $k + 1 }}
                            </span>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- DANH SÁCH ĐÁNH SỐ --}}
        <ol class="lg:col-start-2 lg:row-start-2 lg:self-start grid sm:grid-cols-2 lg:grid-cols-1 gap-3">
            @foreach($coreValues as $k => $v)
                <li>
                    <button type="button" class="cv-item w-full text-left flex items-start gap-4 rounded-2xl p-4
                                   bg-white/60 ring-1 ring-neutral-200/70 transition"
                            style="--c: {{ $v['color'] }}; --t: {{ $v['tint'] }}"
                            data-cv-item="{{ $k }}">
                        <span class="cv-item-num flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-base font-bold text-white">
                            {{ $k + 1 }}
                        </span>
                        <span>
                            <span class="block text-lg font-bold" style="color: {{ $v['color'] }}">{{ $v['title'] }}</span>
                            <span class="mt-0.5 block text-sm text-neutral-600">{{ $v['desc'] }}</span>
                        </span>
                    </button>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ================= DỊCH VỤ PSA ================= --}}
@php
    // Icon dùng chung cho 2 khối PSA & Lớp tài sản (nét 24x24, stroke)
    $svg = [
        // PSA
        'chart'     => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 6-6"/><path d="M15 8h5v5"/>',
        'consult'   => '<path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-6.4A8 8 0 1 1 21 12z"/><path d="M8 11h8M8 14h5"/>',
        'team'      => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'capital'   => '<path d="M12 20V10M18 20V4M6 20v-4"/><path d="M3 20h18"/>',
        'check'     => '<path d="m5 12 5 5L20 7"/>',
        'arrow'     => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        // Khối khách hàng
        'landmark'  => '<path d="M3 21h18M5 21V10M9 21V10M15 21V10M19 21V10"/><path d="M2 10 12 4l10 6H2z"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/>',
        'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'scale'     => '<path d="M12 3v18M8 21h8M4 7h16"/><path d="M6.5 7 3 14a3.5 3.5 0 0 0 7 0L6.5 7zM17.5 7 14 14a3.5 3.5 0 0 0 7 0l-3.5-7z"/>',
        // Mục đích thẩm định (khớp key 'icon' trong config/site.php → home.assetItems)
        'clipboard' => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
        'exchange'  => '<path d="M7 7h13l-4-4M17 17H4l4 4"/>',
        'loan'      => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/>',
        'company'   => '<path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v16M15 9h4a2 2 0 0 1 2 2v10M9 7h2M9 11h2M9 15h2"/>',
        'acquire'   => '<path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
        'legal'     => '<path d="M12 3v18M8 21h8M4 7h16"/><path d="M6.5 7 3 14a3.5 3.5 0 0 0 7 0L6.5 7zM17.5 7 14 14a3.5 3.5 0 0 0 7 0l-3.5-7z"/>',
        'expert'    => '<circle cx="9" cy="7" r="4"/><path d="M2 21v-1a6 6 0 0 1 6-6h2a6 6 0 0 1 3 .8"/><path d="m16 19 2 2 4-4"/>',
        'land'      => '<path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2-6-2z"/><path d="M9 4v14M15 6v14"/>',
        'rent'      => '<circle cx="7.5" cy="15.5" r="4.5"/><path d="m10.7 12.3 9.3-9.3M17 6l3 3M15 8l2 2"/>',
        'liquidate' => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
        'insurance' => '<path d="M12 3 5 6v5c0 4.5 3 8.4 7 10 4-1.6 7-5.5 7-10V6l-7-3z"/><path d="M12 9v5M9.5 11.5h5"/>',
        'gavel'     => '<path d="m14.5 12.5-8 8a2.1 2.1 0 0 1-3-3l8-8"/><path d="m16 16 6-6M8 8l6-6M9 7l8 8M21 11l-8-8"/>',
        'tax'       => '<path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2V3z"/><path d="m9 15 6-6M9.5 9.5h.01M14.5 14.5h.01"/>',
    ];
    $icon = fn (string $key, string $cls = 'h-5 w-5') =>
        '<svg viewBox="0 0 24 24" class="' . $cls . '" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($svg[$key] ?? $svg['check']) . '</svg>';

    $psaServices = [
        [
            'title' => 'Dịch vụ định giá',
            'desc'  => 'Ý kiến định giá phản ánh đầy đủ đặc điểm tài sản và xu hướng thị trường, giúp các bên trong giao dịch ra quyết định khách quan.',
            'items' => ['Định giá bất động sản', 'Định giá máy móc thiết bị', 'Định giá tài sản vô hình', 'Định giá công cụ tài chính'],
            'icon'  => 'chart', 'href' => '/valuation',
            'color' => '#118A7E', 'tint' => '#e6f6f4', 'theme' => 'from-[#0b5f58] via-[#0f766e] to-[#118A7E]',
        ],
        [
            'title' => 'Dịch vụ tư vấn',
            'desc'  => 'Cung cấp báo cáo tư vấn chuyên nghiệp, hỗ trợ khách hàng ứng phó thách thức kinh doanh và tối ưu hiệu quả đầu tư.',
            'items' => ['Tư vấn chính sách đất đai', 'Tư vấn giao dịch bất động sản', 'Đơn xin miễn giảm ngân hàng', 'Hỗ trợ hồ sơ dự án'],
            'icon'  => 'consult', 'href' => '/project-transfer',
            'color' => '#0284c7', 'tint' => '#e0f2fe', 'theme' => 'from-[#0c4a6e] via-[#075985] to-[#0369a1]',
        ],
        [
            'title' => 'Dịch vụ tư vấn chuyên sâu',
            'desc'  => 'Đội ngũ chuyên gia đa ngành phối hợp để xây dựng giải pháp khả thi, phù hợp thực tiễn triển khai của từng doanh nghiệp.',
            'items' => ['Nghiên cứu khả thi', 'Phân tích ngành', 'Nghiên cứu thị trường', 'Ứng dụng quy hoạch đô thị'],
            'icon'  => 'team', 'href' => '/market-research',
            'color' => '#4f46e5', 'tint' => '#eef2ff', 'theme' => 'from-[#1e1b4b] via-[#312e81] to-[#4338ca]',
        ],
        [
            'title' => 'Thị trường vốn và dịch vụ đầu tư',
            'desc'  => 'Đồng hành cùng nhà đầu tư trong mọi giai đoạn từ phân tích cơ hội, quản lý giao dịch đến tối ưu danh mục tài sản.',
            'items' => ['Mua bán/chuyển nhượng tài sản', 'Cho thuê BĐS thương mại', 'Quản lý tài sản', 'Tái cấu trúc danh mục đầu tư'],
            'icon'  => 'capital', 'href' => '/investment-consulting',
            'color' => '#ea580c', 'tint' => '#fff1e7', 'theme' => 'from-[#7c2d12] via-[#9a3412] to-[#c2410c]',
        ],
    ];
@endphp

<section id="services-psa" class="home-sec reveal-up scroll-mt-24">
    <div class="sec-heading">
        <p class="kicker">Our services</p>
        <h2>Dịch vụ PSA</h2>
        <span class="bar"></span>
        <p class="lead">
            Tuân thủ các chuẩn mực đạo đức và tính chính trực, chúng tôi cung cấp các dịch vụ chuyên nghiệp được thiết kế riêng để tạo nên giải pháp đôi bên cùng có lợi.
        </p>
    </div>

    <div class="grid lg:grid-cols-[minmax(0,21rem)_1fr] xl:grid-cols-[minmax(0,23rem)_1fr] gap-4 lg:gap-6" data-psa-root>

        {{-- TAB: mobile = hàng vuốt ngang; desktop = cột dọc --}}
        <div role="tablist" aria-label="Dịch vụ PSA" aria-orientation="vertical"
             class="psa-tabs no-scrollbar -mx-4 px-4 lg:mx-0 lg:px-0 flex lg:flex-col gap-2.5 lg:gap-3 overflow-x-auto lg:overflow-visible snap-x snap-mandatory pb-1 lg:pb-0">
            @foreach($psaServices as $i => $sv)
                <button type="button" role="tab" id="psa-tab-{{ $i }}" aria-controls="psa-panel-{{ $i }}"
                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}"
                        data-psa-tab="{{ $i }}" style="--c: {{ $sv['color'] }}; --t: {{ $sv['tint'] }}"
                        class="psa-tab {{ $i === 0 ? 'is-active' : '' }} group snap-start shrink-0 lg:shrink w-[76%] sm:w-[44%] lg:w-full
                               flex items-center gap-3 lg:gap-4 rounded-2xl bg-white p-3.5 lg:p-5 text-left
                               ring-1 ring-neutral-200/80 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--c)]">
                    <span class="psa-tab-icon flex h-11 w-11 lg:h-12 lg:w-12 shrink-0 items-center justify-center rounded-xl transition">
                        {!! $icon($sv['icon'], 'h-5 w-5 lg:h-6 lg:w-6') !!}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="psa-tab-num block text-[11px] font-bold tracking-[0.2em]">0{{ $i + 1 }}</span>
                        <span class="psa-tab-title block font-semibold leading-snug text-[15px] lg:text-base">{{ $sv['title'] }}</span>
                    </span>
                    <span class="psa-tab-arrow hidden lg:block shrink-0 transition">{!! $icon('arrow', 'h-5 w-5') !!}</span>
                </button>
            @endforeach
        </div>

        {{-- NỘI DUNG --}}
        <div class="relative">
            @foreach($psaServices as $i => $sv)
                <article role="tabpanel" id="psa-panel-{{ $i }}" aria-labelledby="psa-tab-{{ $i }}" data-psa-panel="{{ $i }}"
                         class="psa-panel {{ $i === 0 ? '' : 'hidden' }} relative h-full overflow-hidden rounded-2xl md:rounded-3xl
                                bg-gradient-to-br {{ $sv['theme'] }} text-white p-6 sm:p-8 lg:p-10 shadow-[0_25px_60px_rgba(15,23,42,0.18)]">
                    {{-- hoạ tiết --}}
                    <div class="pointer-events-none absolute inset-0 hero-grid opacity-[0.10]"></div>
                    <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-10 -right-6 text-white/[0.07] hidden sm:block">
                        {!! $icon($sv['icon'], 'h-64 w-64 lg:h-80 lg:w-80') !!}
                    </div>

                    <div class="relative">
                        <div class="psa-anim flex items-center gap-3" style="--i:0">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/25 backdrop-blur">
                                {!! $icon($sv['icon'], 'h-6 w-6') !!}
                            </span>
                            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-white/70">Dịch vụ 0{{ $i + 1 }}</span>
                        </div>

                        <h3 class="psa-anim mt-5 text-2xl/tight sm:text-3xl/tight lg:text-[2.25rem]/[1.15] font-bold" style="--i:1">{{ $sv['title'] }}</h3>
                        <p class="psa-anim mt-3 max-w-2xl text-white/85 leading-relaxed" style="--i:2">{{ $sv['desc'] }}</p>

                        <ul class="mt-6 grid sm:grid-cols-2 gap-2.5 sm:gap-3 max-w-3xl">
                            @foreach($sv['items'] as $k => $item)
                                <li class="psa-anim flex items-center gap-3 rounded-xl bg-white/10 ring-1 ring-white/15 px-4 py-3 backdrop-blur-sm"
                                    style="--i: {{ 3 + $k }}">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white" style="color: {{ $sv['color'] }}">
                                        {!! $icon('check', 'h-3.5 w-3.5') !!}
                                    </span>
                                    <span class="text-sm sm:text-[15px] font-medium">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ $sv['href'] }}" class="psa-anim mt-7 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 shadow-lg transition hover:gap-3"
                           style="--i: 7">
                            Xem chi tiết {!! $icon('arrow', 'h-4 w-4') !!}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= LỚP TÀI SẢN DỊCH VỤ ================= --}}
@php
    // Thông tin hiển thị thêm cho 4 khối khách hàng (theo slug trong config/site.php → home.topServiceCards)
    $sectorMeta = [
        'government' => ['icon' => 'landmark',  'desc' => 'Sở, ban, ngành và cơ quan tiến hành tố tụng.',  'grad' => 'from-sky-400 to-blue-600'],
        'banking'    => ['icon' => 'briefcase', 'desc' => 'Tài sản bảo đảm, giá trị doanh nghiệp, dự án.', 'grad' => 'from-emerald-400 to-teal-600'],
        'vpc'        => ['icon' => 'globe',     'desc' => 'Mạng lưới thẩm định VPC Châu Á – Thái Bình Dương.', 'grad' => 'from-amber-400 to-orange-600'],
        'legal'      => ['icon' => 'scale',     'desc' => 'Tranh chấp, trọng tài và thủ tục pháp lý.',     'grad' => 'from-violet-400 to-fuchsia-600'],
    ];
    $assetShowMobile = 6; // số mục hiện sẵn trên điện thoại, còn lại bấm "Xem thêm"
@endphp

<section class="home-sec relative overflow-hidden rounded-2xl md:rounded-3xl bg-[#082f49] text-white px-4 py-10 sm:px-8 md:px-12 md:py-14">
    {{-- hoạ tiết nền --}}
    <div class="pointer-events-none absolute inset-0 hero-grid opacity-[0.06]"></div>
    <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-teal-400/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 -bottom-24 h-96 w-96 rounded-full bg-sky-500/20 blur-3xl"></div>

    <div class="relative">
        <div class="sec-heading sec-heading--dark">
            <p class="kicker">Asset classes</p>
            <h2>Lớp tài sản dịch vụ</h2>
            <span class="bar"></span>
            <p class="lead">
                Chúng tôi cam kết tìm ra những giải pháp tốt nhất cho những thách thức mà khách hàng gặp phải.
            </p>
        </div>

        {{-- 4 KHỐI KHÁCH HÀNG --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            @foreach($topServiceCards as $card)
                @php $m = $sectorMeta[$card['slug']] ?? ['icon' => 'briefcase', 'desc' => '', 'grad' => 'from-teal-400 to-sky-600']; @endphp
                <a href="/linh-vuc/{{ $card['slug'] }}"
                   class="group relative flex sm:flex-col items-center sm:items-start gap-4 sm:gap-0 overflow-hidden rounded-2xl
                          bg-white/[0.06] ring-1 ring-white/10 p-4 sm:p-6 transition duration-300
                          hover:-translate-y-1 hover:bg-white/[0.1] hover:ring-white/25">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $m['grad'] }} text-white shadow-lg">
                        {!! $icon($m['icon'], 'h-6 w-6') !!}
                    </span>
                    <span class="min-w-0 flex-1 sm:flex-none">
                        <span class="block sm:mt-5 font-semibold text-base md:text-lg leading-snug">{{ $card['title'] }}</span>
                        <span class="mt-1 block text-sm text-white/60 leading-snug">{{ $m['desc'] }}</span>
                        <span class="mt-4 hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-teal-300">
                            Xem dự án <span class="transition group-hover:translate-x-1">{!! $icon('arrow', 'h-4 w-4') !!}</span>
                        </span>
                    </span>
                    <span class="sm:hidden text-teal-300 transition group-hover:translate-x-1">{!! $icon('arrow', 'h-5 w-5') !!}</span>
                </a>
            @endforeach
        </div>

        {{-- MỤC ĐÍCH THẨM ĐỊNH --}}
        <div class="mt-10 md:mt-12 flex items-center gap-4">
            <span class="h-px flex-1 bg-white/15"></span>
            <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.2em] text-white/60">Mục đích thẩm định giá</p>
            <span class="h-px flex-1 bg-white/15"></span>
        </div>

        <ul class="asset-list mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-2.5 md:gap-3"
            style="--show: {{ $assetShowMobile }}" data-asset-list>
            @foreach($assetItems as $item)
                <li class="group flex items-center gap-3 rounded-xl bg-white/[0.04] ring-1 ring-white/10 px-3.5 py-3 transition hover:bg-white/[0.09] hover:ring-teal-300/40">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-teal-400/10 text-teal-300 transition group-hover:bg-teal-400 group-hover:text-slate-900">
                        {!! $icon($item['icon'] ?? 'check', 'h-[18px] w-[18px]') !!}
                    </span>
                    <span class="text-sm text-white/85 leading-snug">{{ $item['label'] }}</span>
                </li>
            @endforeach
        </ul>

        @if(count($assetItems) > $assetShowMobile)
            <div class="mt-4 text-center sm:hidden">
                <button type="button" data-asset-toggle aria-expanded="false"
                        class="inline-flex items-center gap-2 rounded-full bg-white/10 ring-1 ring-white/20 px-5 py-2.5 text-sm font-semibold text-white">
                    <span data-label-more>Xem thêm {{ count($assetItems) - $assetShowMobile }} mục</span>
                    <span data-label-less class="hidden">Thu gọn</span>
                </button>
            </div>
        @endif
    </div>
</section>

{{-- ================= GRID DỊCH VỤ ================= --}}
<section id="services" class="home-sec reveal-up scroll-mt-24">
    <div>
        <div class="sec-heading">
            <p class="kicker">Service classes</p>
            <h2>Lớp tài sản</h2>
            <span class="bar"></span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-5">
            @foreach(($serviceTiles ?? []) as $st)
                {{-- Ô lẻ cuối cùng trên mobile (2 cột) trải rộng cả hàng cho cân --}}
                <article class="group relative aspect-[4/5] max-sm:last:odd:col-span-2 max-sm:last:odd:aspect-[16/9] rounded-2xl overflow-hidden bg-slate-950 shadow-soft">
                    <img
                        src="{{ $imgSrc($st['img'] ?? null) }}"
                        onerror="this.onerror=null;this.src='{{ $PH }}';"
                        alt="{{ $st['title'] ?? 'Service' }}"
                        class="w-full h-full object-cover transition duration-700 group-hover:scale-105"
                        loading="lazy">

                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/20 to-transparent"></div>
                    <div class="absolute top-3 left-3">
                        <svg viewBox="0 0 24 24" class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" stroke-width="1">
                            <path d="M4 20h16M6 20V8l6-4 6 4v12M10 12h4"></path>
                        </svg>
                    </div>
                    <h3 class="absolute left-3 right-3 bottom-3 md:left-4 md:right-4 md:bottom-4 text-white text-sm md:text-base font-semibold leading-tight">{{ $st['title'] ?? 'Dịch vụ' }}</h3>

                    <div class="service-overlay absolute inset-0 bg-brand/90 text-white flex flex-col items-center justify-center translate-y-full transition-transform duration-500">
                        <p class="font-semibold mb-4 px-4 text-center">{{ $st['title'] ?? 'Dịch vụ' }}</p>
                        <a href="{{ $st['href'] ?? '#' }}" class="px-4 py-2 rounded-full border border-white/70 text-sm hover:bg-white hover:text-brand transition">Xem chi tiết</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= HOẠT ĐỘNG + SIDEBAR ================= --}}
<section class="home-sec grid lg:grid-cols-3 gap-6 items-start reveal-up">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-soft ring-1 ring-neutral-200/60">
            <div class="px-5 py-4 border-b">
                <h2 class="text-lg font-bold">Hoạt động công ty</h2>
            </div>
            <ul class="divide-y">
                @foreach(($companyActivities ?? []) as $a)
                <li class="p-4 sm:p-5 flex gap-3 sm:gap-4">
                    <img
                        src="{{ $imgSrc($a['img'] ?? null) }}"
                        onerror="this.onerror=null;this.src='{{ $PH }}';"
                        alt=""
                        class="w-24 h-16 sm:w-28 sm:h-20 shrink-0 rounded-lg object-cover"
                        loading="lazy">
                    <div class="min-w-0">
                        <h3 class="font-semibold leading-snug">{{ $a['title'] ?? '' }}</h3>
                        <p class="text-sm text-neutral-600 mt-1">{{ $a['desc'] ?? '' }}</p>
                        <div class="mt-2 text-xs text-neutral-500 flex items-center gap-3">
                            <span>{{ $a['date'] ?? '' }}</span>
                            <a href="#" class="text-brand">Xem tiếp</a>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-soft ring-1 ring-neutral-200/60 overflow-hidden">

    <!-- HEADER -->
    <div class="px-5 py-3 bg-gray-50 border-b flex justify-between items-center">
        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-700">
            Tin tức
        </h2>
        <a href="/tin-tuc" class="text-xs text-brand hover:underline">Xem tất cả</a>
    </div>

    <!-- LIST -->
    <ul>
        @foreach(($news ?? []) as $n)
        <li class="px-5 py-4 border-b last:border-0 hover:bg-gray-50 transition">

            <a href="/tin-tuc/{{ $n['slug'] }}" class="block">
                
                <h3 class="text-sm font-bold text-gray-800 hover:text-brand leading-snug">
                    {{ $n['title'] }}
                </h3>

                @if(!empty($n['desc']))
                <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                    {{ $n['desc'] }}
                </p>
                @endif

                <div class="flex items-center justify-between mt-2 text-xs text-gray-400">
                    <span>
                        {{ $n['date'] }}
                    </span>

                    <div class="flex items-center gap-3">
                        <span>👁 {{ $n['views'] ?? 0 }}</span>
                        <span class="text-brand">(Xem tiếp)</span>
                    </div>
                </div>

            </a>

        </li>
        @endforeach
    </ul>
</div>
    </div>

    <aside class="space-y-6">
    {{-- Danh sách tin rút gọn: chỉ hiện ở desktop (mobile đã có khối Tin tức đầy đủ phía trên) --}}
    <div class="hidden lg:block bg-white rounded-2xl shadow-soft ring-1 ring-neutral-200/60 overflow-hidden">
    <div class="px-5 py-3 bg-gray-50 border-b">
        <h2 class="text-sm font-bold uppercase tracking-wide text-gray-700">
            Tin tức
        </h2>
    </div>

    <ul>
        @foreach(($news ?? []) as $n)
        <li class="px-5 py-3 flex justify-between items-center border-b last:border-0 hover:bg-gray-50 transition">
            
            <a href="#" class="text-sm text-gray-800 hover:text-brand leading-snug">
                {{ $n['title'] ?? '' }}
            </a>

            <span class="text-xs text-gray-400 whitespace-nowrap ml-4">
                {{ $n['date'] ?? '' }}
            </span>
        </li>
        @endforeach
    </ul>
</div>

        <div class="bg-white rounded-2xl shadow-soft ring-1 ring-neutral-200/60">
            <div class="px-5 py-4 border-b">
                <h3 class="font-semibold">Văn bản pháp luật</h3>
            </div>
            <ul class="p-5 space-y-2 text-sm">
                @foreach(($laws ?? []) as $law)
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 rounded-full bg-accent"></span>{{ $law }}</li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-soft ring-1 ring-neutral-200/60">
            <div class="px-5 py-4 border-b">
                <h3 class="font-semibold">Liên kết web</h3>
            </div>
            <ul class="p-5 space-y-2 text-sm">
                @foreach(($links ?? []) as $l)
                <li><a class="hover:text-brand" href="{{ $l['href'] ?? '#' }}">{{ $l['label'] ?? '' }}</a></li>
                @endforeach
            </ul>
        </div>
    </aside>
</section>

{{-- ================= CASE STUDIES / DỰ ÁN ================= --}}
<section id="reports" class="home-sec reveal-up scroll-mt-24">
    <div class="sec-heading">
        <p class="kicker">Case study</p>
        <h2>Dự án tiêu biểu</h2>
        <span class="bar"></span>
    </div>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
        @foreach(($cases ?? []) as $c)
        <article class="relative rounded-2xl overflow-hidden shadow-soft ring-1 ring-neutral-200/60 reveal">
            <img
                src="{{ $imgSrc($c['img'] ?? null) }}"
                onerror="this.onerror=null;this.src='{{ $PH }}';"
                alt="{{ $c['title'] ?? '' }}"
                class="h-52 md:h-64 w-full object-cover"
                loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/0"></div>
            <div class="absolute left-0 right-0 bottom-0 p-5 text-white">
                <span class="text-xs px-2 py-1 bg-white/15 rounded-full">{{ $c['tag'] ?? '' }}</span>
                <h3 class="mt-2 font-semibold">{{ $c['title'] ?? '' }}</h3>
            </div>
        </article>
        @endforeach
    </div>
</section>

{{-- ================= GLOBAL NETWORK ================= --}}
<section class="home-sec reveal-up">
    <div>
        <div class="rounded-2xl md:rounded-3xl bg-[#071a33] overflow-hidden relative isolate">
            {{-- nền map svg mờ --}}
            <div class="absolute inset-0 -z-10 opacity-30 pointer-events-none">
                <svg viewBox="0 0 1200 560" class="w-full h-full">
                    <path d="M60 240c110-120 210-130 310-90 90 36 132 120 232 120 86 0 132-46 190-70 108-45 186-12 260 42 68 49 150 72 238 36" fill="none" stroke="rgba(255,255,255,.65)" stroke-width="1" />
                    <path d="M40 310c130-46 230 4 310 34 72 27 160 30 232-18 68-45 130-76 210-56 76 19 124 60 214 64 86 4 160-39 220-94" fill="none" stroke="rgba(255,255,255,.55)" stroke-width="1" />
                    <path d="M200 150c80-42 168-30 234 10 62 38 106 86 182 86 72 0 110-40 168-60 92-32 170 16 256 88" fill="none" stroke="rgba(255,255,255,.42)" stroke-width="1" />
                    <path d="M140 420c90-60 180-54 250-26 70 28 132 30 202 0 70-30 136-46 210-30 74 16 130 54 210 50" fill="none" stroke="rgba(255,255,255,.35)" stroke-width="1" />
                </svg>
            </div>

            <div class="relative z-10 p-6 sm:p-8 md:p-12 text-center">
                <p class="text-white/70 uppercase tracking-[0.24em] text-xs">Global network</p>
                <h2 class="text-white text-2xl sm:text-3xl md:text-4xl font-bold mt-3">Mạng lưới thẩm định phủ khắp Việt Nam</h2>
                <span class="block w-14 h-1 bg-amber-400 rounded-full mx-auto mt-4"></span>
                <p class="text-white/70 mt-4 max-w-2xl mx-auto">Kết nối chuyên gia tại các trung tâm kinh tế trọng điểm, phản hồi nhanh và đảm bảo chuẩn chất lượng thống nhất.</p>

                @php
                    $branches = [
                        ['name' => 'Hà Nội', 'pos' => 'top-[18%] left-[38%]'],
                        ['name' => 'Đà Nẵng', 'pos' => 'top-[42%] left-[58%]'],
                        ['name' => 'TP.HCM', 'pos' => 'top-[66%] left-[48%]'],
                        ['name' => 'Cần Thơ', 'pos' => 'top-[84%] left-[34%]'],
                    ];
                @endphp

                {{-- Mobile: lưới chi nhánh gọn gàng --}}
                <div class="sm:hidden mt-8 grid grid-cols-2 gap-3">
                    @foreach($branches as $b)
                        <div class="flex items-center justify-center gap-2 rounded-xl bg-white/5 ring-1 ring-white/10 px-3 py-3">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-60 animate-ping"></span>
                                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                            </span>
                            <span class="text-sm text-white/90">{{ $b['name'] }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Từ sm: bản đồ điểm --}}
                <div class="hidden sm:block relative h-64 md:h-72 mt-8 max-w-2xl mx-auto">
                    @foreach($branches as $b)
                        <div class="absolute {{ $b['pos'] }} -translate-x-1/2 -translate-y-1/2 z-10 flex items-center gap-2">
                            <span class="relative flex h-3 w-3">
                                <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-60 animate-ping"></span>
                                <span class="relative inline-flex h-3 w-3 rounded-full bg-white"></span>
                            </span>
                            <span class="text-xs md:text-sm text-white/90 whitespace-nowrap">{{ $b['name'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA liên hệ: dùng khối CTA ở footer (id="contact") để tránh 2 khối báo giá trùng nhau --}}

<style>
    /* ===== Khung chung cho các khối trang chủ: cùng độ rộng, cùng khoảng cách ===== */
    .home-sec { margin-top: 4rem; }
    @media (min-width: 768px) { .home-sec { margin-top: 6rem; } }

    /* Tiêu đề khối thống nhất */
    .sec-heading { text-align: center; max-width: 48rem; margin: 0 auto 2rem; }
    @media (min-width: 768px) { .sec-heading { margin-bottom: 3rem; } }
    .sec-heading h2 {
        margin-top: .5rem;
        font-size: 1.625rem; line-height: 1.25; font-weight: 700; color: #0c4a6e;
    }
    @media (min-width: 640px) { .sec-heading h2 { font-size: 2rem; } }
    @media (min-width: 768px) { .sec-heading h2 { font-size: 2.25rem; } }
    .sec-heading .bar {
        display: block; width: 3.5rem; height: 4px; border-radius: 9999px;
        background: #fbbf24; margin: 1rem auto 0;
    }
    .sec-heading .lead { margin-top: 1rem; color: #525252; line-height: 1.7; }
    .sec-heading--dark h2 { color: #fff; }
    .sec-heading--dark .lead { color: rgba(255,255,255,.7); }
    .sec-heading--dark .kicker { color: #5eead4; }

    /* ===== CORE VALUES ===== */
    .cv-ring { animation: cvSpin 60s linear infinite; }
    .cv-orbit { animation: cvSpin 14s linear infinite; }
    .cv-orbit-dot {
        position: absolute; left: 50%; top: 0; width: 10px; height: 10px; margin: -5px 0 0 -5px;
        border-radius: 9999px; background: #fbbf24; box-shadow: 0 0 0 4px rgba(251,191,36,.25);
    }
    @keyframes cvSpin { to { transform: rotate(360deg); } }

    .cv-hub-pulse { box-shadow: 0 0 0 0 rgba(14,165,233,.35); animation: cvPulse 3s ease-out infinite; }
    @keyframes cvPulse { 0% { box-shadow: 0 0 0 0 rgba(14,165,233,.35); } 100% { box-shadow: 0 0 0 26px rgba(14,165,233,0); } }

    .cv-node { position: relative; transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s ease; }
    .cv-icon { background: var(--t); color: var(--c); transition: background .3s ease, color .3s ease; }
    .cv-num, .cv-item-num { background: var(--c); }
    .cv-dot { --tw-ring-color: #bae6fd; transition: background .3s ease, transform .3s ease; }

    /* Trạng thái đang nhấn mạnh (hover / tự chạy vòng) */
    .cv-node.is-active { transform: scale(1.1); box-shadow: 0 0 0 4px var(--c), 0 18px 40px rgba(15,23,42,.18); }
    .cv-node.is-active .cv-icon { background: var(--c); color: #fff; }
    .cv-dot.is-active { background: var(--c); --tw-ring-color: var(--c); transform: translate(-50%, -50%) scale(1.25); }
    .cv-item.is-active { background: #fff; box-shadow: 0 0 0 2px var(--c), 0 12px 30px rgba(15,23,42,.08); transform: translateX(4px); }
    @media (max-width: 1023px) { .cv-item.is-active { transform: none; } }

    /* Xuất hiện: vệ tinh bật ra lần lượt khi cuộn tới */
    #coreValues .cv-node { opacity: 0; scale: .6; }
    #coreValues.is-visible .cv-node { opacity: 1; scale: 1; transition: opacity .5s ease var(--d), scale .6s cubic-bezier(.34,1.56,.64,1) var(--d), transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s ease; }

    @media (prefers-reduced-motion: reduce) {
        .cv-ring, .cv-orbit, .cv-hub-pulse { animation: none; }
        #coreValues .cv-node { opacity: 1; scale: 1; }
    }

    /* ===== HERO SLIDER ===== */
    .hero-slide {
        position: absolute; inset: 0;
        opacity: 0; visibility: hidden;
        transition: opacity 900ms ease, visibility 0s linear 900ms;
    }
    .hero-slide.is-active {
        opacity: 1; visibility: visible; z-index: 1;
        transition: opacity 900ms ease, visibility 0s;
    }
    /* Ken Burns: ảnh phóng nhẹ rồi thu về trong lúc slide hiển thị */
    .hero-slide-img { transform: scale(1.08); transition: transform 7s cubic-bezier(.2,.6,.3,1); }
    .hero-slide.is-active .hero-slide-img { transform: scale(1); }

    /* Chữ trượt vào lần lượt */
    .hero-caption > * { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s cubic-bezier(.2,.8,.2,1); }
    .hero-slide.is-active .hero-caption > * { opacity: 1; transform: none; }
    .hero-slide.is-active .hc-1 { transition-delay: .25s; }
    .hero-slide.is-active .hc-2 { transition-delay: .38s; }
    .hero-slide.is-active .hc-3 { transition-delay: .5s; }
    .hero-slide.is-active .hc-4 { transition-delay: .62s; }

    .hero-icon { transition: transform 1.2s cubic-bezier(.2,.8,.2,1), opacity 1s ease; opacity: 0; transform: translateY(-50%) translateX(30px) rotate(-6deg); }
    .hero-slide.is-active .hero-icon { opacity: 1; transform: translateY(-60%) rotate(0); }

    .hero-grid {
        background-image:
            linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px);
        background-size: 44px 44px;
        -webkit-mask-image: radial-gradient(ellipse at 70% 40%, #000 20%, transparent 70%);
        mask-image: radial-gradient(ellipse at 70% 40%, #000 20%, transparent 70%);
    }

    /* Thanh tiến trình: chạy hết thời gian 1 slide thì JS chuyển sang slide sau */
    .hero-seg.is-done .hero-seg-fill { width: 100%; }
    .hero-seg.is-active .hero-seg-fill { animation: heroProgress var(--hero-dur) linear forwards; }
    #heroSlider.is-paused .hero-seg.is-active .hero-seg-fill { animation-play-state: paused; }
    @keyframes heroProgress { from { width: 0; } to { width: 100%; } }

    @media (prefers-reduced-motion: reduce) {
        .hero-slide, .hero-slide-img, .hero-caption > *, .hero-icon { transition: none !important; }
        .hero-slide-img { transform: none !important; }
    }
    /* ===== DỊCH VỤ PSA ===== */
    .no-scrollbar { scrollbar-width: none; }
    .no-scrollbar::-webkit-scrollbar { display: none; }

    .psa-tab-icon { background: var(--t); color: var(--c); }
    .psa-tab-num { color: #a3a3a3; }
    .psa-tab-title { color: #1e293b; }
    .psa-tab-arrow { color: #cbd5e1; }
    .psa-tab:hover { box-shadow: 0 10px 25px rgba(15,23,42,.07); }
    .psa-tab:hover .psa-tab-arrow { color: var(--c); transform: translateX(2px); }

    .psa-tab.is-active { background: var(--c); --tw-ring-color: transparent; box-shadow: 0 14px 30px color-mix(in srgb, var(--c) 35%, transparent); }
    .psa-tab.is-active .psa-tab-icon { background: rgba(255,255,255,.18); color: #fff; }
    .psa-tab.is-active .psa-tab-num { color: rgba(255,255,255,.7); }
    .psa-tab.is-active .psa-tab-title,
    .psa-tab.is-active .psa-tab-arrow { color: #fff; }
    @media (min-width: 1024px) { .psa-tab.is-active { transform: translateX(6px); } }

    /* Nội dung hiện lần lượt mỗi khi đổi tab (hidden → hiện lại sẽ chạy lại animation) */
    .psa-anim { animation: psaIn .55s cubic-bezier(.2,.8,.2,1) both; animation-delay: calc(var(--i, 0) * 60ms); }
    @keyframes psaIn { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }

    /* ===== LỚP TÀI SẢN: mobile chỉ hiện N mục đầu, bấm "Xem thêm" để mở ===== */
    @media (max-width: 639px) {
        .asset-list:not(.is-open) > li:nth-child(n + 7) { display: none; }
    }

    @media (prefers-reduced-motion: reduce) { .psa-anim { animation: none; } }
    .hero-word {
        opacity: 0;
        transform: translateY(22px);
    }
    #heroTitle.hero-animate .hero-word {
        animation: heroWordIn 720ms cubic-bezier(.2,.8,.2,1) forwards;
    }
    @keyframes heroWordIn {
        from { opacity: 0; transform: translateY(22px); }
        to { opacity: 1; transform: translateY(0); }
    }
    #services .group:hover .service-overlay {
        transform: translateY(0%);
    }
    .reveal-up {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 800ms ease, transform 800ms ease;
    }
    .reveal-up.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    @media (max-width: 768px) {
        #services .service-overlay {
            display: none;
        }
        #heroTitle.hero-animate .hero-word {
            animation-duration: 450ms;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        #heroTitle.hero-animate .hero-word,
        .hero-word,
        .reveal-up {
            animation: none !important;
            transition: none !important;
        }
        .hero-word {
            opacity: 1 !important;
            transform: none !important;
        }
    }
    .asset-layer-stripes {
        background-image: repeating-linear-gradient(
            -28deg,
            transparent,
            transparent 22px,
            rgba(16, 185, 129, 0.045) 22px,
            rgba(16, 185, 129, 0.045) 23px
        );
    }
</style>

<script>
    (() => {
        /* ===== HERO SLIDER =====
           - Tự chuyển: khi thanh tiến trình của slide hiện tại chạy xong (animationend) → sang slide sau
           - Tạm dừng (rê chuột / focus / tab ẩn) = dừng animation CSS → chạy tiếp đúng thời gian còn lại
           - Nút ← →, bấm thanh tiến trình, vuốt trên điện thoại, phím mũi tên */
        const hero = document.querySelector('#heroSlider');
        if (hero) {
            const slides = [...hero.querySelectorAll('[data-slide]')];
            const segs = [...hero.querySelectorAll('[data-seg]')];
            const current = hero.querySelector('[data-current]');
            const total = slides.length;
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let index = 0;
            const pauseReasons = new Set();

            const setPaused = (reason, on) => {
                on ? pauseReasons.add(reason) : pauseReasons.delete(reason);
                hero.classList.toggle('is-paused', pauseReasons.size > 0 || reduceMotion);
            };

            const go = (n) => {
                if (total < 2) return;
                index = (n + total) % total;
                slides.forEach((s, k) => {
                    const on = k === index;
                    s.classList.toggle('is-active', on);
                    s.setAttribute('aria-hidden', String(!on));
                    s.querySelectorAll('a').forEach(a => a.tabIndex = on ? 0 : -1);
                });
                segs.forEach((g, k) => {
                    g.classList.remove('is-active');
                    g.classList.toggle('is-done', k < index);
                });
                const seg = segs[index];
                if (seg) { void seg.offsetWidth; seg.classList.add('is-active'); } // restart animation
                if (current) current.textContent = String(index + 1).padStart(2, '0');
            };

            if (total > 1) {
                segs.forEach((g, k) => {
                    g.addEventListener('click', () => go(k));
                    g.querySelector('.hero-seg-fill').addEventListener('animationend', () => {
                        if (g.classList.contains('is-active')) go(index + 1);
                    });
                });
                hero.querySelector('[data-prev]')?.addEventListener('click', () => go(index - 1));
                hero.querySelector('[data-next]')?.addEventListener('click', () => go(index + 1));

                // Rê chuột (desktop) / focus bàn phím → tạm dừng
                hero.addEventListener('mouseenter', () => setPaused('hover', true));
                hero.addEventListener('mouseleave', () => setPaused('hover', false));
                // Chỉ dừng khi focus bằng bàn phím; bấm chuột vào nút ← → không làm slider đứng yên
                hero.addEventListener('focusin', (e) => {
                    if (e.target.matches(':focus-visible')) setPaused('focus', true);
                });
                hero.addEventListener('focusout', () => setPaused('focus', false));
                document.addEventListener('visibilitychange', () => setPaused('hidden', document.hidden));

                // Phím ← →
                hero.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') { e.preventDefault(); go(index - 1); }
                    if (e.key === 'ArrowRight') { e.preventDefault(); go(index + 1); }
                });

                // Vuốt trên điện thoại
                let x0 = null, y0 = null;
                hero.addEventListener('touchstart', (e) => {
                    x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; setPaused('touch', true);
                }, { passive: true });
                hero.addEventListener('touchend', (e) => {
                    if (x0 !== null) {
                        const dx = e.changedTouches[0].clientX - x0;
                        const dy = e.changedTouches[0].clientY - y0;
                        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) go(index + (dx < 0 ? 1 : -1));
                    }
                    x0 = y0 = null; setPaused('touch', false);
                });

                setPaused('init', false);
                go(0);
            }
        }

        /* ===== DỊCH VỤ PSA: tab ↔ nội dung ===== */
        const psaRoot = document.querySelector('[data-psa-root]');
        if (psaRoot) {
            const tabs = [...psaRoot.querySelectorAll('[data-psa-tab]')];
            const panels = [...psaRoot.querySelectorAll('[data-psa-panel]')];
            const tabList = psaRoot.querySelector('[role="tablist"]');
            let current = 0;

            const open = (idx, focus = false) => {
                if (idx === current && !panels[idx].classList.contains('hidden')) return;
                current = idx;
                tabs.forEach((t, i) => {
                    const on = i === idx;
                    t.classList.toggle('is-active', on);
                    t.setAttribute('aria-selected', String(on));
                    t.tabIndex = on ? 0 : -1;
                });
                panels.forEach((p, i) => p.classList.toggle('hidden', i !== idx));
                if (focus) tabs[idx].focus();
                // Mobile: cuộn ngang để tab đang chọn nằm giữa (không làm trang cuộn dọc)
                if (tabList.scrollWidth > tabList.clientWidth) {
                    const t = tabs[idx];
                    tabList.scrollTo({ left: t.offsetLeft - (tabList.clientWidth - t.offsetWidth) / 2, behavior: 'smooth' });
                }
            };

            tabs.forEach((t, i) => t.addEventListener('click', () => open(i)));
            tabList.addEventListener('keydown', (e) => {
                const keys = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
                if (keys[e.key]) { e.preventDefault(); open((current + keys[e.key] + tabs.length) % tabs.length, true); }
                if (e.key === 'Home') { e.preventDefault(); open(0, true); }
                if (e.key === 'End') { e.preventDefault(); open(tabs.length - 1, true); }
            });
        }

        /* ===== LỚP TÀI SẢN: "Xem thêm" trên mobile ===== */
        const assetList = document.querySelector('[data-asset-list]');
        const assetToggle = document.querySelector('[data-asset-toggle]');
        if (assetList && assetToggle) {
            assetToggle.addEventListener('click', () => {
                const open = assetList.classList.toggle('is-open');
                assetToggle.setAttribute('aria-expanded', String(open));
                assetToggle.querySelector('[data-label-more]').classList.toggle('hidden', open);
                assetToggle.querySelector('[data-label-less]').classList.toggle('hidden', !open);
            });
        }

        /* ===== CORE VALUES: liên kết vệ tinh ↔ danh sách, tự chạy vòng khi không ai thao tác ===== */
        const cv = document.querySelector('[data-cv-root]');
        if (cv) {
            const nodes = [...cv.querySelectorAll('[data-cv-node]')];
            const items = [...cv.querySelectorAll('[data-cv-item]')];
            const dots  = [...cv.querySelectorAll('[data-cv-dot]')];
            const total = nodes.length;
            let active = -1, timer = null, userHolding = false, inView = false;

            const setActive = (k) => {
                active = k;
                [nodes, items, dots].forEach(list => list.forEach((el, i) => el.classList.toggle('is-active', i === k)));
            };
            const canAuto = () => inView && !userHolding && !document.hidden
                && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const loop = () => {
                clearInterval(timer);
                if (!canAuto()) return;
                timer = setInterval(() => setActive((active + 1) % total), 2600);
            };

            // Rê chuột / focus vào vệ tinh hoặc mục danh sách → nhấn mạnh mục đó, dừng tự chạy
            [...nodes, ...items].forEach(el => {
                const k = Number(el.dataset.cvNode ?? el.dataset.cvItem);
                const hold = () => { userHolding = true; clearInterval(timer); setActive(k); };
                const release = () => { userHolding = false; loop(); };
                el.addEventListener('mouseenter', hold);
                el.addEventListener('focus', hold);
                el.addEventListener('click', hold);
                el.addEventListener('mouseleave', release);
                el.addEventListener('blur', release);
            });

            // Chỉ tự chạy khi khối đang trong màn hình
            new IntersectionObserver(([e]) => {
                inView = e.isIntersecting;
                if (inView && active < 0) setActive(0);
                loop();
            }, { threshold: 0.35 }).observe(cv);
            document.addEventListener('visibilitychange', loop);
        }

        const revealEls = document.querySelectorAll('.reveal-up');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });
        revealEls.forEach((el) => observer.observe(el));
    })();
</script>
@endsection