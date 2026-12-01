@extends('layouts.main')

@section('content')

<section class="py-8 md:py-24 bg-white rounded-2xl md:rounded-none">

    <div class="max-w-7xl mx-auto px-4 md:px-8">

        <p class="text-brand uppercase tracking-[0.2em] text-xs md:text-sm font-semibold">
            Investment consulting
        </p>

        <h1 class="mt-4 text-3xl sm:text-4xl md:text-5xl font-bold">
            Tư vấn đầu tư - BĐS
        </h1>

        <div class="mt-2 text-lg md:text-xl italic text-neutral-500">
            Real estate investment consulting
        </div>

        <div class="mt-8 md:mt-14 grid lg:grid-cols-2 gap-6 md:gap-8">

            <div class="rounded-3xl border p-6 md:p-8">
                <h3 class="text-xl md:text-2xl font-semibold mb-5">
                    Tư vấn đầu tư
                </h3>

                <p class="text-neutral-700 leading-8">
                    VINAP cung cấp dịch vụ phân tích hiệu quả đầu tư, đánh giá thị trường và tư vấn chiến lược phát triển dự án.
                </p>
            </div>

            <div class="rounded-3xl border p-6 md:p-8 bg-slate-950 text-white">
                <h3 class="text-xl md:text-2xl font-semibold mb-5">
                    Investment advisory
                </h3>

                <p class="text-white/80 leading-8">
                    VINAP provides investment feasibility analysis, market evaluation, and strategic consulting for real estate projects.
                </p>
            </div>

        </div>

    </div>

</section>

@endsection