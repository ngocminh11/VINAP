@extends('layouts.main')
@section('title','VINAP • Trang chủ')
@php
$topServiceCards = config('site.home.topServiceCards');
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

// Dấu chương: đường nối dọc + số thứ tự ở đầu mỗi khối → các khối nối thành 1 mạch liền
$chap = fn (int $n, bool $dark = false) =>
    '<div class="chap' . ($dark ? ' chap--dark' : '') . '" aria-hidden="true">'
    . '<span class="chap-line"><span class="chap-spark"></span></span>'
    . '<span class="chap-num">' . str_pad($n, 2, '0', STR_PAD_LEFT) . '</span></div>';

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
<section id="top" class="relative" data-chapter="Giới thiệu">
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
    <div class="hero-intro relative z-10 mt-4 md:mt-6 bg-white rounded-2xl md:rounded-3xl ring-1 ring-neutral-200/70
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
                <a href="#services" class="btn-primary">Xem dịch vụ</a>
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

<section id="coreValues" class="home-sec band band--soft reveal-up scroll-mt-24" data-chapter="Giá trị cốt lõi">
    {!! $chap(2) !!}
    <div class="cv grid lg:grid-cols-2 lg:grid-rows-[auto_1fr] gap-x-16 gap-y-8 lg:gap-y-6 items-center" data-cv-root>

        {{-- TIÊU ĐỀ --}}
        <div class="text-center lg:text-left lg:col-start-2 lg:row-start-1 lg:self-end">
            <p class="kicker rv" style="--i:0">Core values</p>
            <h2 class="rv mt-2 text-[1.625rem]/tight sm:text-[2rem]/tight md:text-4xl/tight font-bold text-[#0c4a6e]" style="--i:1">
                Tại sao chọn VINAP?
            </h2>
            <span class="rv-bar block w-14 h-1 rounded-full bg-amber-400 mt-4 mx-auto lg:mx-0"></span>
            <p class="rv mt-4 text-neutral-600 leading-relaxed max-w-xl mx-auto lg:mx-0" style="--i:2">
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
                <li class="rv" style="--i: {{ $k + 3 }}">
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

<section id="services" class="home-sec reveal-up scroll-mt-24" data-chapter="Dịch vụ">
    {!! $chap(3) !!}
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
             class="psa-tabs no-scrollbar -mx-4 px-4 scroll-px-4 lg:mx-0 lg:px-0 flex lg:flex-col gap-2.5 lg:gap-3 overflow-x-auto lg:overflow-visible snap-x snap-mandatory pb-1 lg:pb-0">
            @foreach($psaServices as $i => $sv)
                <button type="button" role="tab" id="psa-tab-{{ $i }}" aria-controls="psa-panel-{{ $i }}"
                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}"
                        data-psa-tab="{{ $i }}" style="--c: {{ $sv['color'] }}; --t: {{ $sv['tint'] }}; --i: {{ $i + 3 }}"
                        class="rv psa-tab {{ $i === 0 ? 'is-active' : '' }} group snap-start shrink-0 lg:shrink lg:flex-1 w-[76%] sm:w-[44%] lg:w-full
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
@endphp

<section id="sectors" class="home-sec xband reveal-up text-white scroll-mt-24" data-chapter="Lĩnh vực" data-expand>
    {{-- nền tối: lúc mới cuộn tới là 1 thẻ bo góc, rồi nở ra tràn màn hình --}}
    <div class="xband-bg bg-[#082f49]" aria-hidden="true">
        <div class="absolute inset-0 hero-grid opacity-[0.06]"></div>
        <div class="xband-blob absolute left-[8%] -top-24 h-80 w-80 rounded-full bg-teal-400/20 blur-3xl"></div>
        <div class="xband-blob absolute right-[6%] bottom-0 h-96 w-96 rounded-full bg-sky-500/20 blur-3xl" style="--k:-1"></div>
    </div>

    <div class="relative pt-2 pb-20 md:pb-28">
        {!! $chap(4, true) !!}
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
                <a href="/linh-vuc/{{ $card['slug'] }}" style="--i: {{ $loop->index + 4 }}"
                   class="rv group relative flex sm:flex-col items-center sm:items-start gap-4 sm:gap-0 overflow-hidden rounded-2xl
                          bg-white/[0.06] ring-1 ring-white/10 p-4 sm:p-6 transition duration-300
                          hover:-translate-y-1 hover:bg-white/[0.1] hover:ring-white/25">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $m['grad'] }} text-white shadow-lg">
                        {!! $icon($m['icon'], 'h-6 w-6') !!}
                    </span>
                    <span class="min-w-0 flex-1 sm:flex sm:flex-col sm:w-full">
                        <span class="block sm:mt-5 font-semibold text-base md:text-lg leading-snug">{{ $card['title'] }}</span>
                        <span class="mt-1 block text-sm text-white/60 leading-snug">{{ $m['desc'] }}</span>
                        {{-- mt-auto: link luôn nằm sát đáy thẻ → 4 thẻ thẳng hàng dù tiêu đề dài ngắn khác nhau --}}
                        <span class="hidden sm:inline-flex sm:mt-auto pt-4 items-center gap-1.5 text-sm font-semibold text-teal-300">
                            Xem dự án <span class="transition group-hover:translate-x-1">{!! $icon('arrow', 'h-4 w-4') !!}</span>
                        </span>
                    </span>
                    <span class="sm:hidden text-teal-300 transition group-hover:translate-x-1">{!! $icon('arrow', 'h-5 w-5') !!}</span>
                </a>
            @endforeach
        </div>

    </div>
</section>

{{-- ================= DẢI DỊCH VỤ: 2 băng chữ chạy chéo, nối khối Lĩnh vực (tối) sang Dự án (sáng) ================= --}}
@php $tiles = $serviceTiles ?? []; @endphp
@if(count($tiles))
<div class="ribbons" role="region" aria-label="Các dịch vụ của VINAP">
    <div class="ribbon ribbon--back" aria-hidden="true">
        <div class="ribbon-track ribbon-track--rev">
            @for($r = 0; $r < 4; $r++)
                @foreach($tiles as $st)
                    <span class="ribbon-item">{{ $st['title'] ?? '' }}</span><span class="ribbon-star">✦</span>
                @endforeach
            @endfor
        </div>
    </div>
    <div class="ribbon ribbon--front">
        <div class="ribbon-track">
            {{-- 2 nửa giống hệt nhau → chạy vòng liền mạch; chỉ bộ link đầu tiên được tab/đọc, phần lặp lại là trang trí --}}
            @for($half = 0; $half < 2; $half++)
                <ul class="ribbon-list" @if($half) aria-hidden="true" @endif>
                    @for($r = 0; $r < 2; $r++)
                        @foreach($tiles as $st)
                            <li><a href="{{ $st['href'] ?? '#' }}" class="ribbon-item ribbon-link" @if($half || $r) tabindex="-1" aria-hidden="true" @endif>{{ $st['title'] ?? '' }}</a></li>
                            <li class="ribbon-star" aria-hidden="true">✦</li>
                        @endforeach
                    @endfor
                </ul>
            @endfor
        </div>
    </div>
</div>
@endif

{{-- ================= CASE STUDIES / DỰ ÁN ================= --}}
<section id="reports" class="home-sec reveal-up scroll-mt-24" data-chapter="Dự án">
    @php
        $projects = $projects ?? [];
        $sectorLabel = [
            'government' => ['label' => 'Cơ quan nhà nước',      'cls' => 'bg-sky-50 text-sky-700 ring-sky-200'],
            'banking'    => ['label' => 'Ngân hàng & Doanh nghiệp', 'cls' => 'bg-amber-50 text-amber-700 ring-amber-200'],
        ];
    @endphp
    {!! $chap(5) !!}
    <div class="sec-heading">
        <p class="kicker">Case study</p>
        <h2>Dự án tiêu biểu</h2>
        <span class="bar"></span>
        <p class="lead">Một số tài sản VINAP đã thẩm định cho khối cơ quan nhà nước, ngân hàng và doanh nghiệp.</p>
    </div>

    @if(count($projects))
    <div class="prj" data-prj-root role="region" aria-roledescription="carousel" aria-label="Dự án tiêu biểu">
        <div id="prjTrack" class="prj-track no-scrollbar" data-prj-track tabindex="-1">
            @foreach($projects as $i => $p)
                @php $sec = $sectorLabel[$p['sector']] ?? $sectorLabel['banking']; @endphp
                <article class="prj-card rv group" style="--i: {{ min($i, 3) + 3 }}" data-prj-card aria-roledescription="slide"
                         aria-label="Dự án {{ $i + 1 }} / {{ count($projects) }}">
                    <a href="/linh-vuc/{{ $p['sector'] }}"
                       class="flex h-full flex-col rounded-2xl bg-white ring-1 ring-neutral-200/80 shadow-soft overflow-hidden transition duration-300
                              hover:-translate-y-1.5 hover:shadow-xl hover:ring-2 hover:ring-brand/60
                              focus:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                        <div class="relative aspect-[16/10] overflow-hidden bg-neutral-100">
                            <img src="{{ $imgSrc($p['img'] ?? null) }}"
                                 onerror="this.onerror=null;this.src='{{ $PH }}';"
                                 alt="{{ $p['title'] }}"
                                 class="h-full w-full object-cover scale-[1.04] transition duration-700 group-hover:scale-110"
                                 loading="{{ $i < 3 ? 'eager' : 'lazy' }}" decoding="async">
                            <span class="absolute left-3 top-3 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $sec['cls'] }}">
                                {{ $sec['label'] }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-4 sm:p-5">
                            <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-brand">
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                </svg>
                                <span class="truncate">{{ $p['client'] }}</span>
                            </p>
                            <h3 class="mt-2 font-semibold text-[15px]/snug sm:text-base/snug text-slate-800 line-clamp-3" title="{{ $p['title'] }}">
                                {{ $p['title'] }}
                            </h3>
                            @if(!empty($p['title_en']))
                                <p class="mt-1.5 text-[13px]/relaxed italic text-neutral-500 line-clamp-2">{{ $p['title_en'] }}</p>
                            @endif

                            <div class="mt-auto pt-4">
                                <div class="flex items-center justify-between border-t border-neutral-100 pt-3 text-sm">
                                    <span class="text-neutral-400 tabular-nums">#{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="inline-flex items-center gap-1 font-semibold text-brand">
                                        Xem chi tiết
                                        <svg viewBox="0 0 24 24" class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        {{-- Điều khiển: ← chấm trang → --}}
        <div class="mt-5 md:mt-7 flex items-center justify-center gap-4">
            <button type="button" data-prj-prev aria-controls="prjTrack" aria-label="Dự án trước"
                    class="prj-btn">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <div class="flex items-center gap-2" data-prj-dots></div>
            <button type="button" data-prj-next aria-controls="prjTrack" aria-label="Dự án tiếp theo"
                    class="prj-btn">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
            </button>
        </div>
        <p class="sr-only" aria-live="polite" data-prj-status></p>

        <div class="mt-4 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm">
            <a href="/linh-vuc/government" class="font-medium text-neutral-600 hover:text-brand underline-offset-4 hover:underline">Tất cả dự án khối nhà nước →</a>
            <a href="/linh-vuc/banking" class="font-medium text-neutral-600 hover:text-brand underline-offset-4 hover:underline">Tất cả dự án ngân hàng &amp; doanh nghiệp →</a>
        </div>
    </div>
    @endif
</section>

{{-- ================= GLOBAL NETWORK: bản đồ Việt Nam (có Hoàng Sa, Trường Sa) ================= --}}
@php
    // Toạ độ đã chiếu sang viewBox 560x660 (x = (kinh độ − 102) × 38.4 + 10, y = (23.6 − vĩ độ) × 40 + 6)
    $vnMainland = 'M15.4 54L27.3 40L46.5 48L59.9 38L73.4 38.8L88.7 37.2L100.2 42L115.6 36L127.1 22L137.5 14.4L152.1 26L167.4 32L182.8 32L192.4 38L187.4 56L192.4 68L203.9 74L217.4 82L242.3 88L230.8 96L215.4 104L196.2 114L184.7 132L171.3 148L159.8 164L154 186L161.7 208L177 228L188.6 246L205.8 268L225 288L242.3 302L250 312L265.4 332L275 350L282.6 374L288.4 402L290.3 428L286.5 448L288.4 466L280.7 484L269.2 502L251.9 512L230.8 524L209.7 534L194.3 538L188.6 552L180.9 566L169.4 576L152.1 590L134.8 602L119.4 606.8L114.4 598L117.5 578L119.4 558L107.9 540L104.1 533.2L119.4 528L129 514L144.4 512L159.8 516L169.4 508L180.9 486L198.2 472L219.3 458L223.1 436L221.2 412L225 388L219.3 368L227 346L223.1 328L209.7 316L215.4 300L200.1 292L186.6 276L179 258L157.8 240L146.3 224L131 206L111.8 192L88.7 180L90.6 168L107.9 162L121.4 146L107.9 134L96.4 120L79.1 122L63.8 116L50.3 100L44.6 82L38.8 68L25.4 66Z';
    $vnPhuQuoc = 'M81 533.2L88.7 532L89.9 542L86 549.2L83 544Z';
    $vnSmallIslands = [[186.6, 602], [203.9, 118.8], [229.6, 144.8], [283.4, 334.8]]; // Côn Đảo, Cát Bà, Bạch Long Vĩ, Lý Sơn
    $hoangSa  = [[363.3,318.8],[378.6,288.8],[384.4,292],[401.7,282.8],[407.1,276.8],[404.4,270.8],[374,292],[422,283.6],[395.9,271.2],[379.4,306.8]];
    $truongSa = [[483.5,492.8],[481.6,508],[484.6,515.6],[489.2,534.8],[497.7,542],[486.2,543.2],[465,542.8],[506.5,513.2],[518.8,542.8],[473.9,554.8],[455.4,596],[427.8,604],[390.9,604.4],[502.7,568.4],[529.6,554],[434.3,585.2],[495.8,596.8],[407.4,598.4]];

    // Chi nhánh / trung tâm: toạ độ trên bản đồ + vị trí nhãn (trái/phải)
    $branches = [
        ['name' => 'Hà Nội',   'region' => 'Miền Bắc',                'x' => 157.8, 'y' => 108.8, 'side' => 'right'],
        ['name' => 'Đà Nẵng',  'region' => 'Miền Trung',              'x' => 248.8, 'y' => 308,   'side' => 'right'],
        ['name' => 'TP.HCM',   'region' => 'Miền Nam',                'x' => 190.5, 'y' => 518.8, 'side' => 'right'],
        ['name' => 'Cần Thơ',  'region' => 'Đồng bằng sông Cửu Long', 'x' => 155.2, 'y' => 548.8, 'side' => 'left'],
    ];
@endphp

<section id="network" class="home-sec xband reveal-up scroll-mt-24" data-chapter="Mạng lưới" data-expand>
    <div class="xband-bg bg-[#071a33]" aria-hidden="true">
        <div class="absolute inset-0 hero-grid opacity-[0.05]"></div>
        <div class="xband-blob absolute left-[4%] top-1/3 h-96 w-96 rounded-full bg-teal-500/15 blur-3xl"></div>
        <div class="xband-blob absolute right-[6%] -top-24 h-96 w-96 rounded-full bg-sky-500/15 blur-3xl" style="--k:-1"></div>
    </div>

    <div class="relative pt-2">
        {!! $chap(6, true) !!}
        <div class="relative grid lg:grid-cols-[1fr_1.1fr] items-center gap-6 lg:gap-4 pb-12 md:pb-20" data-net-root>

            {{-- CHỮ + THẺ CHI NHÁNH --}}
            <div class="text-center lg:text-left">
                <p class="rv text-xs uppercase tracking-[0.24em] text-teal-300" style="--i:0">Global network</p>
                <h2 style="--i:1" class="rv mt-3 text-2xl/tight sm:text-3xl/tight md:text-4xl/tight font-bold text-white text-balance">
                    Mạng lưới thẩm định phủ khắp Việt Nam
                </h2>
                <span class="rv-bar mt-4 block h-1 w-14 rounded-full bg-amber-400 mx-auto lg:mx-0"></span>
                <p style="--i:2" class="rv mt-4 text-white/70 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Kết nối chuyên gia tại các trung tâm kinh tế trọng điểm, phản hồi nhanh và đảm bảo chuẩn chất lượng thống nhất.
                </p>

                <ul class="mt-8 grid grid-cols-2 gap-3 text-left">
                    @foreach($branches as $k => $b)
                        <li class="rv" style="--i: {{ $k + 3 }}">
                            <button type="button" data-net-item="{{ $k }}"
                                    class="net-item w-full h-full flex items-start gap-3 rounded-2xl bg-white/[0.05] ring-1 ring-white/10 p-3.5 sm:p-4 text-left transition
                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-300">
                                <span class="net-item-pin mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-400/15 text-teal-300 transition">
                                    <svg viewBox="0 0 24 24" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>
                                    </svg>
                                </span>
                                <span class="min-w-0">
                                    <span class="block font-semibold text-white">{{ $b['name'] }}</span>
                                    <span class="mt-0.5 block text-xs sm:text-[13px] text-white/55 leading-snug">{{ $b['region'] }}</span>
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- BẢN ĐỒ --}}
            <div class="relative mx-auto w-full max-w-[22rem] sm:max-w-[28rem] lg:max-w-[34rem] order-first lg:order-none">
                <svg viewBox="0 0 560 660" class="w-full h-auto overflow-visible" role="img"
                     aria-labelledby="vnMapTitle vnMapDesc">
                    <title id="vnMapTitle">Bản đồ mạng lưới VINAP tại Việt Nam</title>
                    <desc id="vnMapDesc">Bản đồ Việt Nam gồm quần đảo Hoàng Sa và Trường Sa, đánh dấu các trung tâm Hà Nội, Đà Nẵng, TP.HCM và Cần Thơ.</desc>
                    <defs>
                        <linearGradient id="vnLand" x1="0" y1="0" x2="0.4" y2="1">
                            <stop offset="0%" stop-color="#2dd4bf"/>
                            <stop offset="55%" stop-color="#0d9488"/>
                            <stop offset="100%" stop-color="#0e7490"/>
                        </linearGradient>
                        <radialGradient id="vnPointGlow">
                            <stop offset="0%" stop-color="#fbbf24" stop-opacity=".55"/>
                            <stop offset="100%" stop-color="#fbbf24" stop-opacity="0"/>
                        </radialGradient>
                    </defs>

                    {{-- Biển Đông --}}
                    <text x="418" y="436" class="vn-sea" text-anchor="middle">BIỂN ĐÔNG</text>

                    {{-- Đường nối hành chính ra quần đảo (Đà Nẵng → Hoàng Sa, Khánh Hòa → Trường Sa) --}}
                    <path d="M252 306 Q 310 280 368 292" class="vn-link"/>
                    <path d="M286 474 Q 360 500 438 540" class="vn-link"/>

                    {{-- Đất liền: lớp bóng + lớp chính --}}
                    <path d="{{ $vnMainland }}" transform="translate(7 9)" fill="#000" fill-opacity=".28"/>
                    <path d="{{ $vnMainland }}" fill="url(#vnLand)" stroke="#99f6e4" stroke-opacity=".7" stroke-width="1.6" stroke-linejoin="round"/>
                    <path d="{{ $vnPhuQuoc }}" fill="url(#vnLand)" stroke="#99f6e4" stroke-opacity=".7" stroke-width="1.2" stroke-linejoin="round"/>
                    @foreach($vnSmallIslands as [$ix, $iy])
                        <circle cx="{{ $ix }}" cy="{{ $iy }}" r="3" fill="#2dd4bf"/>
                    @endforeach

                    {{-- Quần đảo Hoàng Sa --}}
                    <ellipse cx="393" cy="294" rx="44" ry="36" class="vn-archi"/>
                    @foreach($hoangSa as [$ix, $iy])
                        <circle cx="{{ $ix }}" cy="{{ $iy }}" r="2.8" fill="#5eead4"/>
                    @endforeach
                    <text x="393" y="352" text-anchor="middle" class="vn-archi-label">QĐ. HOÀNG SA</text>
                    <text x="393" y="370" text-anchor="middle" class="vn-archi-sub">(Việt Nam)</text>

                    {{-- Quần đảo Trường Sa --}}
                    <ellipse cx="462" cy="549" rx="84" ry="66" class="vn-archi"/>
                    @foreach($truongSa as [$ix, $iy])
                        <circle cx="{{ $ix }}" cy="{{ $iy }}" r="2.8" fill="#5eead4"/>
                    @endforeach
                    <text x="462" y="634" text-anchor="middle" class="vn-archi-label">QĐ. TRƯỜNG SA</text>
                    <text x="462" y="652" text-anchor="middle" class="vn-archi-sub">(Việt Nam)</text>

                    {{-- Đường mạng lưới nối các trung tâm --}}
                    <path d="M157.8 108.8 C 255 150, 300 235, 248.8 308 S 268 470, 190.5 518.8 S 162 540, 155.2 548.8" class="vn-route"/>

                    {{-- Các điểm trung tâm --}}
                    @foreach($branches as $k => $b)
                        <g class="vn-pt" data-net-pt="{{ $k }}" transform="translate({{ $b['x'] }} {{ $b['y'] }})" style="--d: {{ $k * 0.5 }}s">
                            <circle r="26" fill="url(#vnPointGlow)" class="vn-pt-glow"/>
                            <circle r="7" class="vn-pt-ring"/>
                            <circle r="6.5" fill="#fff" stroke="#f59e0b" stroke-width="3" class="vn-pt-core"/>
                            <text x="{{ $b['side'] === 'left' ? -14 : 14 }}" y="6" text-anchor="{{ $b['side'] === 'left' ? 'end' : 'start' }}" class="vn-pt-label">{{ $b['name'] }}</text>
                        </g>
                    @endforeach
                </svg>
            </div>
        </div>
    </div>
</section>

{{-- CTA liên hệ: dùng khối CTA ở footer (id="contact") để tránh 2 khối báo giá trùng nhau --}}

<style>
    /* ===== Khung chung cho các khối trang chủ: cùng độ rộng, cùng khoảng cách ===== */
    /* khoảng cách nhỏ vì mỗi khối đã mở đầu bằng "dấu chương" (đường nối dọc) */
    .home-sec { margin-top: 1.5rem; }
    @media (min-width: 768px) { .home-sec { margin-top: 2rem; } }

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
    /* ===== BẢN ĐỒ MẠNG LƯỚI ===== */
    .vn-sea { font-size: 19px; font-weight: 600; letter-spacing: .32em; fill: rgba(255,255,255,.2); font-style: italic; }
    .vn-archi { fill: rgba(94,234,212,.06); stroke: rgba(94,234,212,.55); stroke-width: 1.4; stroke-dasharray: 5 5; }
    .vn-archi-label { font-size: 15px; font-weight: 700; letter-spacing: .06em; fill: #99f6e4; }
    .vn-archi-sub { font-size: 13px; fill: rgba(255,255,255,.6); }
    .vn-link { fill: none; stroke: rgba(94,234,212,.45); stroke-width: 1.4; stroke-dasharray: 3 5; }
    .vn-route { fill: none; stroke: #fbbf24; stroke-width: 2.2; stroke-linecap: round; stroke-dasharray: 7 7; opacity: .85;
                animation: vnRoute 1.6s linear infinite; }
    @keyframes vnRoute { to { stroke-dashoffset: -28; } }

    .vn-pt { cursor: pointer; }
    .vn-pt-ring { fill: none; stroke: #fbbf24; stroke-width: 2; transform-box: fill-box; transform-origin: center;
                  animation: vnPing 2.4s ease-out infinite; animation-delay: var(--d); }
    @keyframes vnPing { 0% { transform: scale(1); opacity: .9; } 100% { transform: scale(3.6); opacity: 0; } }
    .vn-pt-glow { opacity: 0; transition: opacity .3s ease; }
    .vn-pt-core { transform-box: fill-box; transform-origin: center; transition: transform .3s cubic-bezier(.34,1.56,.64,1), fill .3s ease; }
    .vn-pt-label { font-size: 19px; font-weight: 700; fill: #fff; stroke: #071a33; stroke-width: 5px; paint-order: stroke; stroke-linejoin: round; transition: fill .3s ease; }

    .vn-pt.is-active .vn-pt-glow { opacity: 1; }
    .vn-pt.is-active .vn-pt-core { transform: scale(1.45); fill: #fbbf24; }
    .vn-pt.is-active .vn-pt-label { fill: #fbbf24; }
    .net-item.is-active { background: rgba(255,255,255,.1); --tw-ring-color: rgba(251,191,36,.7); }
    .net-item.is-active .net-item-pin { background: #fbbf24; color: #071a33; }

    @media (prefers-reduced-motion: reduce) { .vn-route, .vn-pt-ring { animation: none; } }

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

    /* ===== DỰ ÁN TIÊU BIỂU (carousel cuộn ngang, 1.15 / 2 / 3 thẻ mỗi khung) ===== */
    .prj-track {
        --gap: 1rem;
        --per: 1.15;
        display: flex;
        gap: var(--gap);
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        overscroll-behavior-x: contain;
        /* chừa chỗ cho bóng đổ + hiệu ứng nhấc thẻ khi hover */
        padding: .75rem 1rem 1.5rem;
        margin: -.75rem -1rem -1.5rem;
        scroll-padding-inline: 1rem;
    }
    @media (min-width: 640px)  { .prj-track { --per: 2; } }
    @media (min-width: 768px)  { .prj-track { --gap: 1.5rem; } }
    @media (min-width: 1024px) {
        .prj-track { --per: 3; padding-inline: .75rem; margin-inline: -.75rem; scroll-padding-inline: .75rem; }
    }
    .prj-card {
        flex: 0 0 calc((100% - (var(--per) - 1) * var(--gap)) / var(--per));
        scroll-snap-align: start;
        min-width: 0;
    }
    .prj-btn {
        display: inline-flex; align-items: center; justify-content: center;
        height: 2.75rem; width: 2.75rem; border-radius: 9999px;
        background: #fff; color: #334155;
        box-shadow: 0 1px 2px rgba(15,23,42,.06), 0 0 0 1px rgba(15,23,42,.08);
        transition: background-color .2s, color .2s, transform .2s, box-shadow .2s;
    }
    .prj-btn[hidden] { display: none; }
    .prj-btn:hover { background: #118A7E; color: #fff; box-shadow: 0 8px 20px -6px rgba(17,138,126,.55); }
    .prj-btn:active { transform: scale(.94); }
    .prj-btn:focus { outline: none; }
    .prj-btn:focus-visible { box-shadow: 0 0 0 3px rgba(17,138,126,.45); }
    .prj-dot {
        height: .5rem; width: .5rem; border-radius: 9999px;
        background: #d4d4d4; transition: width .3s, background-color .3s;
    }
    .prj-dot:hover { background: #a3a3a3; }
    .prj-dot.is-active { width: 1.75rem; background: #118A7E; }
    .prj-dot:focus { outline: none; }
    .prj-dot:focus-visible { box-shadow: 0 0 0 3px rgba(17,138,126,.45); }
    @media (prefers-reduced-motion: reduce) { .prj-track { scroll-behavior: auto; } }

    /* =====================================================================
       FLOW — nối các khối thành 1 mạch liền thay vì các thẻ rời rạc
       ===================================================================== */

    /* Tràn hết bề ngang màn hình nhưng nội dung vẫn thẳng hàng với khung 1320px */
    .band, .xband, .ribbons { margin-inline: calc(50% - 50vw); }
    .band, .xband { padding-inline: calc(50vw - 50%); position: relative; }

    /* Dải nền nhạt, mép trên/dưới tan dần vào nền trang → không có đường cắt */
    .band--soft {
        padding-block: .5rem 4rem;
        background: linear-gradient(180deg, rgba(236,249,247,0) 0%, #ecf9f7 16%, #eef7fc 84%, rgba(238,247,252,0) 100%);
    }

    /* Dải tối: nền (xband-bg) được JS "nở" từ thẻ bo góc → tràn màn hình khi cuộn tới */
    .xband { isolation: isolate; }
    .xband-bg {
        position: absolute; inset: 0; z-index: -1; overflow: hidden; pointer-events: none;
        clip-path: inset(0 var(--bx, 0px) round var(--br, 0px));
    }
    .xband-blob { translate: 0 calc(var(--par, 0) * 60px * var(--k, 1)); }
    .xband.reveal-up { opacity: 1; transform: none; }   /* chữ/thẻ bên trong tự xuất hiện lần lượt */

    /* Dấu chương: đường dọc vẽ xuống + số thứ tự (tạo "xương sống" xuyên suốt trang) */
    .chap { display: flex; flex-direction: column; align-items: center; margin-bottom: 1.25rem; }
    @media (min-width: 768px) { .chap { margin-bottom: 1.75rem; } }
    .chap-line {
        position: relative; display: block; width: 2px; height: 3rem; border-radius: 2px;
        background: linear-gradient(to bottom, rgba(17,138,126,0), rgba(17,138,126,.55));
        transform-origin: top; transform: scaleY(0);
    }
    @media (min-width: 768px) { .chap-line { height: 4.5rem; } }
    .chap-spark {
        position: absolute; left: 50%; top: 0; width: 6px; height: 6px; margin-left: -3px; border-radius: 9999px;
        background: #fbbf24; box-shadow: 0 0 10px 2px rgba(251,191,36,.7); opacity: 0;
    }
    .chap-num {
        margin-top: .5rem; display: grid; place-items: center; height: 2.4rem; width: 2.4rem; border-radius: 9999px;
        font-size: .75rem; font-weight: 800; letter-spacing: .04em; color: #118A7E; background: #fff;
        box-shadow: 0 0 0 1px rgba(17,138,126,.25), 0 8px 18px -6px rgba(17,138,126,.45);
        opacity: 0; scale: .4;
    }
    .chap--dark .chap-line { background: linear-gradient(to bottom, rgba(94,234,212,0), rgba(94,234,212,.7)); }
    .chap--dark .chap-num { color: #5eead4; background: rgba(255,255,255,.06); box-shadow: 0 0 0 1px rgba(94,234,212,.4), 0 0 24px -4px rgba(94,234,212,.5); }

    .is-visible > .chap .chap-line,
    .is-visible > * > .chap .chap-line { transform: scaleY(1); transition: transform .8s cubic-bezier(.65,0,.35,1); }
    .is-visible > .chap .chap-num,
    .is-visible > * > .chap .chap-num { opacity: 1; scale: 1; transition: opacity .4s ease .65s, scale .55s cubic-bezier(.34,1.56,.64,1) .65s; }
    .is-visible > .chap .chap-spark,
    .is-visible > * > .chap .chap-spark { animation: chapSpark 2.6s ease-in 1.2s infinite; }
    @keyframes chapSpark { 0% { top: 0; opacity: 0; } 15% { opacity: 1; } 85% { opacity: 1; } 100% { top: 100%; opacity: 0; } }

    /* Xuất hiện lần lượt: dùng animation + thuộc tính translate (không đụng transform/transition hover) */
    .reveal-up:not(.is-visible) .rv,
    .reveal-up:not(.is-visible) .sec-heading > * { opacity: 0; }
    .reveal-up.is-visible .rv { animation: rvIn .75s cubic-bezier(.2,.8,.2,1) both; animation-delay: calc(var(--i, 0) * 90ms + 250ms); }
    .reveal-up.is-visible .sec-heading > * { animation: rvIn .75s cubic-bezier(.2,.8,.2,1) both; }
    .reveal-up.is-visible .sec-heading > :nth-child(1) { animation-delay: .25s; }
    .reveal-up.is-visible .sec-heading > :nth-child(2) { animation-delay: .34s; }
    .reveal-up.is-visible .sec-heading > :nth-child(3) { animation-delay: .43s; }
    .reveal-up.is-visible .sec-heading > :nth-child(4) { animation-delay: .52s; }
    @keyframes rvIn { from { opacity: 0; translate: 0 26px; } to { opacity: 1; translate: none; } }
    /* gạch vàng dưới tiêu đề: kéo dài ra */
    .rv-bar, .sec-heading .bar { transform-origin: center; }
    @media (min-width: 1024px) { #coreValues .rv-bar, #network .rv-bar { transform-origin: left; } }
    .reveal-up:not(.is-visible) .rv-bar { transform: scaleX(0); }
    .reveal-up.is-visible .rv-bar,
    .reveal-up.is-visible .sec-heading .bar { animation: barIn .7s cubic-bezier(.65,0,.35,1) .5s both; }
    @keyframes barIn { from { transform: scaleX(0); } to { transform: scaleX(1); } }

    /* Banner lùi nhẹ + tối dần khi cuộn qua (JS đặt --hp 0→1) */
    #heroSlider { transform-origin: 50% 0; }
    #heroSlider::after {
        content: ""; position: absolute; inset: 0; z-index: 30; pointer-events: none;
        background: #0b1220; opacity: calc(var(--hp, 0) * .55);
    }

    /* ===== Dải chữ chạy (thay lưới "Lớp tài sản" cũ) — gối lên mép dưới khối tối ===== */
    .ribbons { position: relative; z-index: 5; margin-top: -3.25rem; padding-block: 1.75rem; overflow-x: clip; }
    @media (min-width: 768px) { .ribbons { margin-top: -4rem; padding-block: 2.25rem; } }
    .ribbon { width: 112vw; margin-left: -6vw; overflow: hidden; white-space: nowrap; }
    .ribbon--front {
        position: relative; z-index: 2; rotate: -2deg;
        background: #fbbf24; color: #0f172a;
        box-shadow: 0 18px 40px -14px rgba(15,23,42,.45);
    }
    .ribbon--back {
        position: absolute; left: 0; top: 50%; translate: 0 -50%; rotate: 2.2deg;
        background: #118A7E; color: rgba(255,255,255,.85);
    }
    .ribbon-track { display: flex; width: max-content; animation: ribbonMove 38s linear infinite; }
    .ribbon-track--rev { animation-direction: reverse; animation-duration: 46s; }
    .ribbon-list { display: flex; align-items: center; flex-shrink: 0; }
    .ribbon-item {
        display: inline-flex; align-items: center; padding: .8rem 1.1rem;
        font-size: .9rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em;
    }
    @media (min-width: 768px) { .ribbon-item { padding: 1rem 1.5rem; font-size: 1.05rem; } }
    .ribbon-link { border-radius: .5rem; transition: color .2s, background-color .2s; }
    .ribbon-link:hover { background: #0f172a; color: #fbbf24; }
    .ribbon-link:focus { outline: none; }
    .ribbon-link:focus-visible { box-shadow: inset 0 0 0 2px #0f172a; }
    .ribbon-star { display: inline-flex; align-items: center; font-size: .8rem; opacity: .55; }
    .ribbon--front:hover .ribbon-track,
    .ribbon--front:focus-within .ribbon-track { animation-play-state: paused; }
    @keyframes ribbonMove { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* ===== Khối CTA (footer) nằm tách hẳn bên dưới dải "Mạng lưới", có khoảng thở ===== */
    body:has(#network) footer { margin-top: 3rem; }
    @media (min-width: 768px) { body:has(#network) footer { margin-top: 4.5rem; } }

    /* ===== Thanh chương bên trái (màn ≥ 1440px) ===== */
    .rail {
        position: fixed; left: 18px; top: 50%; z-index: 40; translate: -12px -50%;
        opacity: 0; pointer-events: none; transition: opacity .4s ease, translate .4s ease; display: none;
    }
    @media (min-width: 1440px) { .rail { display: block; } }
    .rail.is-on { opacity: 1; translate: 0 -50%; pointer-events: auto; }
    .rail { padding: .9rem .55rem; border-radius: 9999px; background: rgba(255,255,255,.78); backdrop-filter: blur(8px);
            box-shadow: 0 0 0 1px rgba(15,23,42,.06), 0 10px 30px -12px rgba(15,23,42,.25); }
    .rail ol { position: relative; display: flex; flex-direction: column; gap: 1.1rem; }
    .rail-track, .rail-fill { position: absolute; left: 50%; top: 1.2rem; bottom: 1.2rem; width: 2px; margin-left: -1px; border-radius: 2px; }
    .rail-track { background: #e2e8f0; }
    .rail-fill { background: #118A7E; transform-origin: top; transform: scaleY(var(--rp, 0)); }
    .rail a { position: relative; z-index: 1; display: grid; place-items: center; height: 14px; width: 14px; }
    .rail-dot { height: 10px; width: 10px; border-radius: 9999px; background: #fff; box-shadow: 0 0 0 2px #cbd5e1; transition: all .3s ease; }
    .rail a.is-done .rail-dot { box-shadow: 0 0 0 2px #118A7E; }
    .rail a.is-active .rail-dot { background: #118A7E; box-shadow: 0 0 0 3px #fff, 0 0 0 5px #118A7E; scale: 1.15; }
    .rail-label {
        position: absolute; left: calc(100% + 16px); top: 50%; translate: -6px -50%; white-space: nowrap;
        padding: .3rem .65rem; border-radius: 9999px; font-size: .72rem; font-weight: 700; color: #fff; background: #0f172a;
        opacity: 0; pointer-events: none; transition: opacity .25s ease, translate .25s ease;
    }
    .rail a:hover .rail-label, .rail a:focus-visible .rail-label { opacity: 1; translate: 0 -50%; }
    .rail a:focus { outline: none; }

    @media (prefers-reduced-motion: reduce) {
        .chap-line { transform: none !important; transition: none !important; }
        .chap-num { opacity: 1 !important; scale: 1 !important; transition: none !important; }
        .chap-spark { display: none; }
        .rv, .sec-heading > *, .rv-bar, .sec-heading .bar { animation: none !important; opacity: 1 !important; transform: none !important; }
        .ribbon-track { animation: none; }
        .xband-blob { translate: none; }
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

        /* ===== BẢN ĐỒ MẠNG LƯỚI: thẻ chi nhánh ↔ điểm trên bản đồ ===== */
        const net = document.querySelector('[data-net-root]');
        if (net) {
            const items = [...net.querySelectorAll('[data-net-item]')];
            const pts = [...net.querySelectorAll('[data-net-pt]')];
            const setNet = (k) => {
                items.forEach((el, i) => el.classList.toggle('is-active', i === k));
                pts.forEach((el, i) => el.classList.toggle('is-active', i === k));
            };
            [...items, ...pts].forEach(el => {
                const k = Number(el.dataset.netItem ?? el.dataset.netPt);
                el.addEventListener('mouseenter', () => setNet(k));
                el.addEventListener('focus', () => setNet(k));
                el.addEventListener('click', () => setNet(k));
                el.addEventListener('mouseleave', () => setNet(-1));
                el.addEventListener('blur', () => setNet(-1));
            });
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
                    const tr = tabs[idx].getBoundingClientRect(), lr = tabList.getBoundingClientRect();
                    // đưa tab về sát lề trái, chừa 16px (khớp scroll-padding của danh sách tab)
                    tabList.scrollTo({ left: tabList.scrollLeft + (tr.left - lr.left) - 16, behavior: 'smooth' });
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

        /* ===== DỰ ÁN TIÊU BIỂU =====
           Thứ tự đã được xáo ngẫu nhiên ở server. Nút ← → chuyển theo "trang" (3 / 2 / 1 thẻ tuỳ màn hình),
           tới cuối thì quay vòng về đầu. Vuốt ngang trên điện thoại dùng cuộn gốc + scroll-snap. */
        const prj = document.querySelector('[data-prj-root]');
        if (prj) {
            const track = prj.querySelector('[data-prj-track]');
            const cards = [...track.querySelectorAll('[data-prj-card]')];
            const dotsBox = prj.querySelector('[data-prj-dots]');
            const status = prj.querySelector('[data-prj-status]');
            const n = cards.length;
            let per = 1, pages = 1, dots = [];

            const offsetOf = i => cards[i].offsetLeft - cards[0].offsetLeft;
            const indexNow = () => {
                const x = track.scrollLeft;
                let best = 0;
                cards.forEach((_, i) => { if (Math.abs(offsetOf(i) - x) < Math.abs(offsetOf(best) - x)) best = i; });
                return best;
            };
            const pageStart = p => Math.max(0, Math.min(p * per, n - per));
            const pageOf = i => (i >= n - per ? pages - 1 : Math.floor(i / per));

            const measure = () => {
                const cs = getComputedStyle(track);
                const inner = track.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight);
                const gap = parseFloat(cs.columnGap) || 0;
                per = Math.max(1, Math.floor((inner + gap + 2) / (cards[0].offsetWidth + gap)));
                const newPages = Math.max(1, Math.ceil(n / per));
                if (newPages !== pages || !dots.length) {
                    pages = newPages;
                    dotsBox.innerHTML = '';
                    dots = Array.from({ length: pages }, (_, p) => {
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.className = 'prj-dot';
                        b.setAttribute('aria-label', `Nhóm dự án ${p + 1} / ${pages}`);
                        b.addEventListener('click', () => go(p));
                        dotsBox.appendChild(b);
                        return b;
                    });
                }
                dotsBox.hidden = pages < 2;
                prj.querySelectorAll('[data-prj-prev],[data-prj-next]').forEach(b => b.hidden = pages < 2);
                sync();
            };

            const sync = () => {
                const i = indexNow();
                const p = pageOf(i);
                dots.forEach((d, k) => {
                    d.classList.toggle('is-active', k === p);
                    d.setAttribute('aria-current', k === p ? 'true' : 'false');
                });
                const last = Math.min(n, i + per);
                status.textContent = per > 1 ? `Dự án ${i + 1}–${last} / ${n}` : `Dự án ${i + 1} / ${n}`;
            };

            const go = p => {
                p = (p + pages) % pages;                       // quay vòng
                track.scrollTo({ left: offsetOf(pageStart(p)) });
            };

            // đo lại trước mỗi lần bấm để luôn đúng số thẻ/khung (xoay màn hình, font tải chậm…)
            prj.querySelector('[data-prj-prev]').addEventListener('click', () => { measure(); go(pageOf(indexNow()) - 1); });
            prj.querySelector('[data-prj-next]').addEventListener('click', () => { measure(); go(pageOf(indexNow()) + 1); });

            let raf = 0;
            track.addEventListener('scroll', () => { cancelAnimationFrame(raf); raf = requestAnimationFrame(sync); }, { passive: true });
            let rt = 0;
            window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(measure, 150); });
            measure();
        }

        /* ===== FLOW: chuyển cảnh theo vị trí cuộn =====
           - Dải tối [data-expand]: nền nở từ thẻ bo góc (thẳng hàng nội dung) → tràn màn hình
           - Banner: lùi nhẹ + tối dần khi cuộn qua
           - Thanh chương bên trái (≥1440px): chấm từng khối + vạch tiến độ */
        {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const bands = [...document.querySelectorAll('[data-expand]')].map(el => ({ el, start: 0 }));
            const heroEl = document.querySelector('#heroSlider');
            const chapters = [...document.querySelectorAll('[data-chapter]')];
            const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));

            // Thanh chương
            const rail = document.createElement('nav');
            rail.className = 'rail';
            rail.setAttribute('aria-label', 'Các phần của trang chủ');
            rail.innerHTML = '<span class="rail-track"></span><span class="rail-fill"></span><ol></ol>';
            const railList = rail.querySelector('ol');
            const railLinks = chapters.map((sec, i) => {
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = '#' + sec.id;
                a.innerHTML = `<span class="rail-dot"></span><span class="rail-label">${String(i + 1).padStart(2, '0')} · ${sec.dataset.chapter}</span>`;
                a.setAttribute('aria-label', sec.dataset.chapter);
                li.appendChild(a);
                railList.appendChild(li);
                return a;
            });
            if (chapters.length > 2) document.body.appendChild(rail);

            const measure = () => bands.forEach(b => { b.start = parseFloat(getComputedStyle(b.el).paddingLeft) || 0; });

            let ticking = false;
            const frame = () => {
                ticking = false;
                const vh = window.innerHeight;
                const y = window.scrollY;

                bands.forEach(({ el, start }) => {
                    const r = el.getBoundingClientRect();
                    if (r.bottom < -50 || r.top > vh + 50) return;
                    const p = reduce ? 1 : clamp((vh - r.top) / (vh * 0.75));
                    const e = 1 - Math.pow(1 - p, 3);                       // ease-out
                    el.style.setProperty('--bx', (start * (1 - e)).toFixed(1) + 'px');
                    el.style.setProperty('--br', (28 * (1 - e)).toFixed(1) + 'px');
                    if (!reduce) el.style.setProperty('--par', clamp((vh - r.top) / (vh + r.height), 0, 1).toFixed(3));
                });

                if (heroEl && !reduce) {
                    const h = heroEl.offsetHeight;
                    const hp = clamp(y / h);
                    heroEl.style.transform = hp > 0 ? `translate3d(0, ${(hp * h * 0.14).toFixed(1)}px, 0) scale(${(1 - hp * 0.06).toFixed(4)})` : '';
                    heroEl.style.setProperty('--hp', hp.toFixed(3));
                }

                if (rail.isConnected) {
                    let active = 0;
                    chapters.forEach((sec, i) => { if (sec.getBoundingClientRect().top <= vh * 0.45) active = i; });
                    railLinks.forEach((a, i) => {
                        a.classList.toggle('is-active', i === active);
                        a.classList.toggle('is-done', i < active);
                        if (i === active) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
                    });
                    const max = document.documentElement.scrollHeight - vh;
                    rail.style.setProperty('--rp', max > 0 ? clamp(y / max).toFixed(3) : 0);
                    rail.classList.toggle('is-on', y > vh * 0.5);
                }
            };
            const request = () => { if (!ticking) { ticking = true; requestAnimationFrame(frame); } };
            measure();
            frame();
            window.addEventListener('scroll', request, { passive: true });
            window.addEventListener('resize', () => { measure(); request(); });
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