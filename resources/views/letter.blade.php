@extends('layouts.main')
@section('title','VINAP • Thư ngỏ')

@section('content')
{{-- LOGO BACKGROUND --}}
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none -z-10">
        <img src="{{ asset('images/vinaplogo.png') }}"
             class="w-[400px] md:w-[700px] lg:w-[900px] opacity-[0.08] mix-blend-multiply select-none"
             alt="">
    </div>
{{-- Breadcrumb --}}
<nav class="text-sm text-neutral-500 mb-4">
    <a href="/" class="hover:text-brand">Trang chủ</a>
    <span class="mx-1">/</span>
    <span class="text-neutral-700">Thư ngỏ</span>
</nav>

{{-- Hero --}}
{{-- Hero + lời mời hợp tác gộp chung 1 khối trên cùng --}}
<section class="sec gradient-border">
    <div class="flex flex-col lg:flex-row lg:items-end gap-5 lg:gap-10">
        <div class="flex-1 min-w-0">
            <p class="sec-kicker">OPEN LETTER</p>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mt-1">
                Thư gửi Quý Khách hàng <span class="text-brand">/ Dear Clients</span>
            </h1>
            <p class="mt-2 text-neutral-600">Chúng tôi trân trọng cảm ơn sự tin tưởng và đồng hành cùng VINAP.</p>
            <p class="mt-1 text-neutral-600">
                <b class="font-semibold text-neutral-800">Hợp tác cùng VINAP</b> –
                chúng tôi sẵn sàng đồng hành trong từng quyết định quan trọng.
            </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a class="btn-primary" href="/#services">Xem dịch vụ</a>
            <a class="btn-ghost" href="{{ route('capacity') }}">Hồ sơ năng lực</a>
        </div>
    </div>
</section>

{{-- Thư ngỏ song ngữ --}}
<section class="mt-6 grid lg:grid-cols-2 gap-6">
    <article class="sec reveal">
        <div class="sec-head">
            <div class="w-1.5 h-6 rounded bg-accent"></div>
            <h2 class="sec-title">Kính gửi Quý Khách hàng</h2>
        </div>
        <div class="prose-like space-y-3">
            <p>VINAP chân thành cảm ơn Quý Khách hàng đã tin tưởng lựa chọn dịch vụ thẩm định giá và tư vấn đầu tư của chúng tôi. Với hơn 10 năm kinh nghiệm, chúng tôi theo đuổi phương châm <strong>Chuyên nghiệp – Chính xác – Minh bạch – Khách quan</strong>, cung cấp báo cáo rõ ràng, dữ liệu kiểm chứng và quy trình chuẩn mực.</p>
            <p>VINAP được cấp mã số doanh nghiệp <strong>0312126946</strong>; Giấy chứng nhận đủ điều kiện kinh doanh dịch vụ thẩm định giá số <strong>096/TĐG</strong>. Đội ngũ thẩm định viên được cấp thẻ hành nghề bởi Bộ Tài chính và được đào tạo định kỳ.</p>
            <ul class="list-dot space-y-2">
                <li>Giải pháp phù hợp mục đích sử dụng: tín dụng, M&A, kế toán, tranh tụng, đấu giá…</li>
                <li>Thời gian phản hồi nhanh, cam kết tiến độ.</li>
                <li>Bảo mật thông tin và tuân thủ pháp luật.</li>
            </ul>
        </div>
    </article>

    <article class="sec reveal">
        <div class="sec-head">
            <div class="w-1.5 h-6 rounded bg-accent"></div>
            <h2 class="sec-title">Dear Clients</h2>
        </div>
        <div class="prose-like space-y-3">
            <p>We deeply appreciate your trust in VINAP’s valuation and investment consulting services. With 10+ years of operation, we stand by <strong>Professionalism – Precision – Transparency – Objectivity</strong>, delivering clear reports, verifiable data, and compliant procedures.</p>
            <p>VINAP is registered under business code <strong>0312126946</strong> and holds the eligibility certificate <strong>096/TDG</strong>. Our valuers are licensed by the Ministry of Finance and trained regularly.</p>
            <ul class="list-dot space-y-2">
                <li>Fit-for-purpose solutions: credit, M&A, accounting, litigation, auction, etc.</li>
                <li>Rapid response with firm timelines.</li>
                <li>Confidentiality and legal compliance.</li>
            </ul>
        </div>
    </article>
</section>

{{-- Testimonials: bảng 2 cột kiểu mẫu nghiêm túc --}}
<section class="mt-8">
    <div class="sec-head">
        <div class="w-1.5 h-6 rounded bg-accent"></div>
        <h2 class="sec-title">Lời khen – Đánh giá / Testimonials from Clients</h2>
    </div>

    <div class="bg-white rounded-2xl shadow-soft overflow-hidden border border-neutral-200/70">
        <div class="overflow-x-auto">
            {{-- tbl-stack: trên mobile mỗi dòng xếp dọc (tên ở trên, lời khen ở dưới) thay vì cuộn ngang --}}
            <table class="tbl-stack w-full text-[13px] md:text-sm table-fixed">
                <colgroup>
                    <col class="w-[320px] md:w-[360px]">
                    <col>
                </colgroup>
                <tbody>
                    @foreach($testimonials as $t)
                    @php
                    $viParas = is_array($t['vi'] ?? null) ? $t['vi'] : (isset($t['vi']) ? [$t['vi']] : []);
                    $enParas = is_array($t['en'] ?? null) ? $t['en'] : (isset($t['en']) ? [$t['en']] : []);
                    @endphp
                    <tr class="align-top odd:bg-white even:bg-brand-50/40">
                        {{-- Cột trái: tên, chức danh VI/EN --}}
                        <td class="p-4 pb-0 md:p-5 md:border-b border-neutral-200/70">
                            <div class="font-semibold text-neutral-900">{{ $t['person'] }}</div>
                            @if(!empty($t['role_vi']))
                            <div class="text-xs text-neutral-700">{{ $t['role_vi'] }}</div>
                            @endif
                            @if(!empty($t['role_en']))
                            <div class="text-xs italic text-neutral-600 mt-1">{{ $t['role_en'] }}</div>
                            @endif
                        </td>

                        {{-- Cột phải: các đoạn VI rồi EN tương ứng --}}
                        <td class="p-4 md:p-5 border-b border-neutral-200/70 md:border-l">
                            @foreach($viParas as $i => $p)
                            <p class="leading-relaxed">“{{ $p }}”</p>
                            @if(isset($enParas[$i]))
                            <p class="mt-2 italic text-neutral-700">“{{ $enParas[$i] }}”</p>
                            @endif
                            @if($i < count($viParas)-1) <div class="h-2">
        </div> @endif
        @endforeach

        {{-- Nếu số đoạn EN > VI, hiển thị phần EN dư --}}
        @if(count($enParas) > count($viParas))
        @for($j = count($viParas); $j < count($enParas); $j++)
            <p class="mt-2 italic text-neutral-700">“{{ $enParas[$j] }}”</p>
            @endfor
            @endif
            </td>
            </tr>
            @endforeach
            </tbody>
            </table>
    </div>
    </div>
</section>

@endsection