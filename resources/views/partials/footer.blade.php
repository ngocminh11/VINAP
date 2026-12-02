<footer class="mt-6 md:mt-10">

    {{-- CTA báo giá → trang Liên hệ. Ẩn khi đang ở chính trang Liên hệ. --}}
    @unless(request()->routeIs('contact'))
    <section id="contact" class="max-w-[1320px] mx-auto px-4 md:px-6 scroll-mt-24">
        <div class="cta relative isolate overflow-hidden rounded-2xl md:rounded-3xl text-white">

            {{-- hoạ tiết nền --}}
            <div class="cta-grid pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
            <div class="cta-glow pointer-events-none absolute -z-10" aria-hidden="true"></div>
            <div class="cta-rings pointer-events-none absolute -z-10" aria-hidden="true"><span></span><span></span><span></span></div>

            <div class="grid md:grid-cols-[1fr_auto] items-center gap-7 md:gap-10 p-6 sm:p-8 md:p-10 lg:px-14 lg:py-12">

                <div class="text-center md:text-left">
                    <p class="inline-flex items-center gap-2 rounded-full bg-white/10 ring-1 ring-white/20 px-3 py-1 text-[11px] font-semibold uppercase tracking-[.18em] text-white/90">
                        <span class="cta-dot"></span> Tư vấn &amp; báo giá
                    </p>
                    <h3 class="mt-4 text-[1.625rem]/tight sm:text-3xl/tight lg:text-[2.25rem]/tight font-bold">
                        Cần báo giá <span class="text-amber-300">thẩm định</span>?
                    </h3>
                    <p class="mt-3 text-white/80 text-sm md:text-base leading-relaxed max-w-xl mx-auto md:mx-0">
                        Gửi thông tin tài sản cần thẩm định, chuyên viên VINAP sẽ liên hệ tư vấn và báo giá sớm nhất.
                    </p>
                    <ul class="mt-5 flex flex-wrap justify-center md:justify-start gap-x-5 gap-y-2 text-[13px] text-white/85">
                        @foreach(['Tư vấn tận tình', 'Bảo mật hồ sơ', 'Chuẩn mực thẩm định Việt Nam'] as $perk)
                            <li class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-amber-300 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.6l7.3-7.3a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
                                {{ $perk }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-col sm:flex-row md:flex-col items-stretch gap-3 md:min-w-[260px]">
                    <a href="{{ route('contact') }}" class="cta-btn group">
                        <span>Liên hệ ngay</span>
                        <span class="cta-btn-ico" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg>
                        </span>
                    </a>
                    <a href="tel:0917168816" class="cta-tel">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2Z"/></svg>
                        <span>Hotline <b class="font-semibold tracking-wide">0917 168 816</b></span>
                    </a>
                </div>

            </div>
        </div>
    </section>
    @endunless

    <style>
        .cta { background: linear-gradient(120deg, #0a5f58 0%, #118A7E 45%, #059669 100%); }
        .cta-grid {
            background-image:
                linear-gradient(rgba(255,255,255,.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 40px 40px;
            -webkit-mask-image: linear-gradient(90deg, transparent 30%, #000 85%);
                    mask-image: linear-gradient(90deg, transparent 30%, #000 85%);
        }
        .cta-glow {
            width: 520px; height: 520px; right: -140px; top: -260px; border-radius: 9999px;
            background: radial-gradient(circle, rgba(252,211,77,.28), transparent 65%);
        }
        .cta-rings { right: 6%; top: 50%; width: 0; height: 0; }
        .cta-rings span {
            position: absolute; left: 50%; top: 50%; border-radius: 9999px;
            border: 1px solid rgba(255,255,255,.16); transform: translate(-50%, -50%);
            animation: ctaRing 6s ease-out infinite;
        }
        .cta-rings span:nth-child(1) { width: 180px; height: 180px; }
        .cta-rings span:nth-child(2) { width: 320px; height: 320px; animation-delay: -2s; }
        .cta-rings span:nth-child(3) { width: 460px; height: 460px; animation-delay: -4s; }
        @keyframes ctaRing { 0%, 100% { opacity: .35; } 50% { opacity: 1; } }

        .cta-dot { position: relative; width: 8px; height: 8px; border-radius: 9999px; background: #fcd34d; }
        .cta-dot::after {
            content: ""; position: absolute; inset: 0; border-radius: inherit; background: inherit;
            animation: ctaPing 1.8s cubic-bezier(0,0,.2,1) infinite;
        }
        @keyframes ctaPing { 75%, 100% { transform: scale(2.6); opacity: 0; } }

        .cta-btn {
            position: relative; overflow: hidden; display: inline-flex; align-items: center; justify-content: space-between; gap: 1rem;
            padding: .5rem .5rem .5rem 1.5rem; min-height: 3.5rem; border-radius: 9999px;
            background: #fff; color: #0c6a62; font-weight: 700; font-size: 1rem;
            box-shadow: 0 14px 30px -12px rgba(0,0,0,.45);
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .cta-btn::before {          /* vệt sáng lướt qua nút */
            content: ""; position: absolute; inset: 0; width: 40%;
            background: linear-gradient(100deg, transparent, rgba(17,138,126,.14), transparent);
            transform: translateX(-120%) skewX(-20deg);
            animation: ctaShine 3.6s ease-in-out infinite;
        }
        @keyframes ctaShine { 0%, 55% { transform: translateX(-120%) skewX(-20deg); } 100% { transform: translateX(320%) skewX(-20deg); } }
        .cta-btn-ico {
            display: grid; place-items: center; width: 2.5rem; height: 2.5rem; border-radius: 9999px;
            background: #118A7E; color: #fff; transition: transform .25s ease, background-color .25s ease;
        }
        .cta-btn:hover { transform: translateY(-2px); box-shadow: 0 20px 36px -14px rgba(0,0,0,.5); }
        .cta-btn:hover .cta-btn-ico { transform: translateX(3px); background: #f59e0b; }
        .cta-btn:focus-visible, .cta-tel:focus-visible { outline: 3px solid #fcd34d; outline-offset: 3px; }

        .cta-tel {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            min-height: 3.25rem; padding: 0 1.25rem; border-radius: 9999px;
            border: 1px solid rgba(255,255,255,.35); color: #fff; font-size: .9375rem;
            transition: background-color .2s ease, border-color .2s ease;
        }
        .cta-tel:hover { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.6); }

        @media (max-width: 767px) { .cta-rings { right: 50%; top: 100%; } }
        @media (prefers-reduced-motion: reduce) {
            .cta-rings span, .cta-dot::after, .cta-btn::before { animation: none; }
        }
    </style>

    {{-- FOOTER --}}
    <section class="mt-10 md:mt-16 border-t bg-white">
        <div class="max-w-[1320px] mx-auto px-4 md:px-6 py-8 md:py-10 grid sm:grid-cols-2 md:grid-cols-3 gap-8">

            <div>
                <h4 class="font-semibold text-sm uppercase">VINAP</h4>
                <p class="mt-3 text-sm text-neutral-600 leading-relaxed">
                    Số 9, Nhà Bè, TP.HCM<br>
                    Hotline: 0917 168 816<br>
                    Email: hanh.tran@vinap.vn
                </p>
            </div>

            <div>
                <h4 class="font-semibold text-sm uppercase">Liên kết</h4>
                <ul class="mt-3 text-sm space-y-2">
                    @foreach(($links ?? []) as $l)
                        <li><a href="{{ $l['href'] }}" class="hover:text-brand">{{ $l['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="font-semibold text-sm uppercase">Pháp lý</h4>
                <ul class="mt-3 text-sm space-y-2">
                    @foreach(($laws ?? []) as $law)
                        <li>{{ $law }}</li>
                    @endforeach
                </ul>
            </div>

        </div>

        <div class="border-t py-4 text-xs text-neutral-500 text-center">
            © {{ date('Y') }} VINAP
        </div>
    </section>

</footer>
