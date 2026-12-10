<x-master-layout title="Whiscrashow - منصة عربية لتوثيق لغات البرمجة">

    <div dir="rtl"
        class="relative overflow-hidden bg-[#090d16] text-slate-100 selection:bg-yellow-500 selection:text-slate-950 font-sans">

        {{-- خلفية شبكية هادية --}}
        <div aria-hidden="true"
            class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b12_1px,transparent_1px),linear-gradient(to_bottom,#1e293b12_1px,transparent_1px)] bg-[size:3rem_3rem] pointer-events-none">
        </div>

        {{-- إضاءة خلفية --}}
        <div aria-hidden="true"
            class="absolute top-12 left-1/2 -translate-x-1/2 w-[500px] h-[300px] max-w-full bg-yellow-500/10 rounded-full blur-[120px] pointer-events-none">
        </div>

        {{-- ═══════════════════════════════════════════ --}}
        {{-- 1. Hero --}}
        {{-- ═══════════════════════════════════════════ --}}
        <section class="relative pt-14 pb-16 lg:pt-20 lg:pb-24 px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto">

                <div class="text-center max-w-3xl mx-auto mb-10">
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-tight">
                        منصة عربية لتوثيق
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-amber-300 to-yellow-500">
                            لغات البرمجة
                        </span>
                    </h1>

                    <p class="mt-4 text-slate-300 text-base sm:text-lg leading-relaxed">
                        شروحات ومقالات تقنية مكتوبة بالعربي، بأمثلة كود جاهزة للتجربة.
                    </p>

                    <blockquote class="mt-6 text-sm sm:text-base text-slate-400 leading-loose">
                        <p>قف دون رأيك في الحياة مجاهداً،</p>
                        <p class="text-yellow-400/90 font-semibold">إن الحياة عقيدة وجهاد.</p>
                    </blockquote>
                </div>

                {{-- شاشة التيرمنال --}}
                <div
                    class="relative rounded-2xl bg-[#0b0f19] border border-yellow-500/25 shadow-[0_0_40px_rgba(234,179,8,0.10)] overflow-hidden">

                    <div class="flex items-center justify-between px-5 py-3 bg-[#111827] border-b border-slate-800/80"
                        dir="ltr">
                        <div class="flex items-center gap-2" aria-hidden="true">
                            <span class="w-3 h-3 rounded-full bg-red-500/80 inline-block"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-500/80 inline-block"></span>
                            <span class="w-3 h-3 rounded-full bg-green-500/80 inline-block"></span>
                        </div>
                        <div class="text-xs font-mono text-yellow-400 font-bold tracking-widest flex items-center gap-2">
                            <span aria-hidden="true">🎮</span> WHISCRASHOW_CONSOLE.php
                        </div>
                        <div class="text-xs font-mono text-slate-400 hidden sm:block">PHP | LARAVEL | JS</div>
                    </div>

                    <div class="p-6 sm:p-8 bg-[#090d16]" dir="rtl">
                        <p class="text-base sm:text-lg leading-loose text-slate-300 max-w-3xl">
                            أهلاً بك في <span class="text-yellow-400 font-bold">Whiscrashow</span>،
                            مكان عربي بسيط لتوثيق لغات البرمجة. هنا بنشرح
                            <span class="text-purple-400 font-semibold">PHP</span> و<span
                                class="text-blue-400 font-semibold">Laravel</span> و<span
                                class="text-amber-300 font-semibold">JavaScript</span> خطوة بخطوة،
                            بـ<span class="text-green-300">أمثلة كود واضحة</span> تقدر تنسخها وتجربها بنفسك.
                            <span class="inline-block w-2 h-4 bg-yellow-400/80 align-middle mr-1" aria-hidden="true"></span>
                        </p>
                    </div>

                    <div
                        class="px-6 py-3.5 bg-[#070a12] border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-4">
                        <div class="text-xs font-mono text-emerald-400/90 font-semibold flex items-center gap-2" dir="ltr">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block" aria-hidden="true"></span>
                            READY
                        </div>

                        <a href="{{ route('blog.main') }}"
                            class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-yellow-500 hover:bg-yellow-400 text-slate-950 text-sm font-bold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300 focus-visible:ring-offset-2 focus-visible:ring-offset-[#070a12]">
                            تصفّح المقالات
                        </a>
                    </div>

                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════ --}}
        {{-- 2. أحدث المقالات --}}
        {{-- ═══════════════════════════════════════════ --}}
        <section id="latest-articles" class="relative py-16 lg:py-20 px-4 sm:px-6 lg:px-8 border-t border-slate-800/60">
            <div class="max-w-6xl mx-auto">

                <div class="flex items-end justify-between mb-10">
                    <div>
                        <span class="text-yellow-400/90 font-mono text-xs tracking-widest block mb-2" dir="ltr">//
                            LATEST_ARTICLES</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                            أحدث المقالات المضافة
                        </h2>
                    </div>

                    <a href="{{ route('blog.main') }}"
                        class="hidden sm:inline-flex items-center gap-2 text-sm font-semibold text-yellow-400 hover:text-yellow-300 transition-colors group focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400 rounded">
                        عرض الكل
                        <svg class="w-4 h-4 rtl:rotate-180 transform group-hover:-translate-x-1 transition-transform"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                @if ($latestPosts->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($latestPosts as $post)
                            <article
                                class="group rounded-2xl bg-slate-900/70 border border-slate-800/90 hover:border-yellow-500/40 transition-colors duration-200 flex flex-col overflow-hidden">

                                <a href="{{ route('blog.show', $post) }}" tabindex="-1" aria-hidden="true"
                                    class="relative block h-48 w-full overflow-hidden bg-slate-950">
                                    @if ($post->image)
                                        <img src="{{ asset('storage/' . $post->image->file_path) }}"
                                            alt="{{ $post->image->alt_text ?: $post->title }}" loading="lazy" width="640"
                                            height="416"
                                            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                    @else
                                        <div
                                            class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-slate-900 to-slate-950">
                                            <svg class="w-9 h-9 mb-2 text-yellow-500/60" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                            </svg>
                                            <span class="text-xs text-slate-400 line-clamp-1">{{ $post->title }}</span>
                                        </div>
                                    @endif
                                </a>

                                <div class="p-5 flex flex-col flex-grow">
                                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-2.5">
                                        <time datetime="{{ $post->created_at->toIso8601String() }}">
                                            {{ $post->created_at->diffForHumans() }}
                                        </time>
                                    </div>

                                    <h3
                                        class="text-lg font-bold text-white group-hover:text-yellow-400 transition-colors mb-2.5 line-clamp-2 leading-snug">
                                        <a href="{{ route('blog.show', $post) }}"
                                            class="focus:outline-none focus-visible:underline">
                                            {{ $post->title }}
                                        </a>
                                    </h3>

                                    <p class="text-slate-300/90 text-sm leading-relaxed mb-5 line-clamp-2 flex-grow">
                                        {{ Str::limit(strip_tags($post->content), 95) }}
                                    </p>

                                    <a href="{{ route('blog.show', $post) }}"
                                        class="inline-flex items-center gap-1.5 text-xs font-bold text-yellow-400 hover:text-yellow-300 transition-colors pt-3.5 border-t border-slate-800/80 focus:outline-none focus-visible:underline">
                                        <span>اقرأ المقال</span>
                                        <span aria-hidden="true">←</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8 text-center sm:hidden">
                        <a href="{{ route('blog.main') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-slate-200 text-sm font-bold">
                            عرض كل المقالات
                        </a>
                    </div>
                @else
                    <div class="py-16 text-center bg-slate-900/30 rounded-2xl border border-slate-800">
                        <h3 class="text-lg font-bold text-white mb-2">لا توجد مقالات منشورة بعد</h3>
                        <p class="text-slate-400 text-sm">الشروحات والأكواد هتبدأ تظهر هنا قريب.</p>
                    </div>
                @endif

            </div>
        </section>

        {{-- ═══════════════════════════════════════════ --}}
        {{-- 3. تواصل أو اقتراح موضوع --}}
        {{-- ═══════════════════════════════════════════ --}}
        <section class="relative py-14 lg:py-16 px-4 sm:px-6 lg:px-8">
            <div
                class="max-w-4xl mx-auto rounded-2xl bg-slate-900/60 border border-slate-800/90 p-6 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="text-center sm:text-right">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white mb-1.5">
                        عندك موضوع أو سؤال حابب نشرحه؟
                    </h2>
                    <p class="text-slate-300 text-sm leading-relaxed">
                        ابعت اقتراحك أو ملاحظتك على الشروحات وهنضيفه في خطة المقالات.
                    </p>
                </div>

                <a href="{{ route('contact') }}"
                    class="shrink-0 inline-flex items-center justify-center px-6 py-3 rounded-xl border border-yellow-500/40 bg-yellow-500/10 hover:bg-yellow-500 hover:text-slate-950 text-yellow-400 text-sm font-bold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                    تواصل معنا
                </a>
            </div>
        </section>

    </div>

</x-master-layout>
