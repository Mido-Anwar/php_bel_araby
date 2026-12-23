<x-master-layout title="Whiscrashow - منصة عربية لتوثيق لغات البرمجة">

    <div dir="rtl"
        class="relative overflow-hidden bg-[#090d16] text-slate-100 selection:bg-yellow-500 selection:text-slate-950 font-sans">

        {{-- خلفية شبكية هادية --}}
        <div aria-hidden="true"
            class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b14_1px,transparent_1px),linear-gradient(to_bottom,#1e293b14_1px,transparent_1px)] bg-[size:3rem_3rem] pointer-events-none">
        </div>

        {{-- إضاءات خلفية ناعمة --}}
        <div aria-hidden="true"
            class="absolute -top-24 right-1/4 w-[480px] h-[320px] max-w-full bg-yellow-500/10 rounded-full blur-[120px] pointer-events-none">
        </div>
        <div aria-hidden="true"
            class="absolute top-40 left-1/4 w-[360px] h-[260px] max-w-full bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none">
        </div>

        {{-- ═══════════════════════════════════════════ --}}
        {{-- 1. Hero Section (عصري وبلمسة برمجية أصيلة)  --}}
        {{-- ═══════════════════════════════════════════ --}}
        <section class="relative pt-14 pb-20 lg:pt-20 lg:pb-28 px-4 sm:px-6 lg:px-8">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                {{-- العمود الأيمن: الرسالة الرئيسية والأزرار --}}
                <div class="lg:col-span-7 text-center lg:text-right space-y-6">
                    <div
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-yellow-500/10 border border-yellow-500/25 text-yellow-300 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>توثيق عربي مبسّط · من الأساسيات للاحتراف</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.2] tracking-tight">
                        افهم لغات البرمجة
                        <span class="text-yellow-400 block mt-1">بالعربي ومن الجذور</span>
                    </h1>

                    <p class="text-slate-300/90 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        منصة عربية متخصصة في تبسيط توثيق لغات البرمجة، الدوال المدمجة، والمفاهيم الأساسية اللي قام
                        عليها عالم السوفت وير — بأسلوب مباشر وأمثلة كود واضحة.
                    </p>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="#latest-articles"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-slate-950 font-extrabold text-sm transition-colors shadow-lg shadow-yellow-500/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300">
                            <span>تصفّح أحدث المقالات</span>
                            <span aria-hidden="true">←</span>
                        </a>

                        <a href="{{ route('blog.main') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 border border-slate-700/80 text-slate-100 font-bold text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                            <span>كل الشروحات</span>
                        </a>
                    </div>

                    {{-- شريط لغات وتقنيات --}}
                    <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-x-5 gap-y-2 text-xs text-slate-400 font-mono"
                        dir="ltr">
                        <span class="text-yellow-300 font-bold">C</span>
                        <span class="text-slate-700">•</span>
                        <span class="text-slate-300">PHP</span>
                        <span class="text-slate-700">•</span>
                        <span class="text-slate-300">Laravel</span>
                        <span class="text-slate-700">•</span>
                        <span class="text-slate-300">MySQL</span>
                        <span class="text-slate-700">•</span>
                        <span class="text-slate-300">JavaScript</span>
                    </div>
                </div>

                {{-- العمود الأيسر: نافذة كود لغة C التاريخية --}}
                <div class="lg:col-span-5">
                    <div
                        class="relative rounded-2xl bg-[#070a12] border border-slate-800 shadow-[0_0_50px_rgba(0,0,0,0.6)] overflow-hidden">
                        {{-- شريط النافذة --}}
                        <div class="flex items-center justify-between px-4 py-3 bg-[#101624] border-b border-slate-800/80"
                            dir="ltr">
                            <div class="flex items-center gap-1.5" aria-hidden="true">
                                <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-400/80"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-400/80"></span>
                            </div>
                            <span class="text-[11px] font-mono text-slate-400">hello.c</span>
                        </div>

                        {{-- محتوى الكود --}}
                        <pre class="p-5 sm:p-6 text-xs sm:text-sm font-mono leading-relaxed overflow-x-auto text-left"
                            dir="ltr"><code><span class="text-slate-500">/* The classic program that started it all (1978) */</span>
<span class="text-fuchsia-400">#include</span> <span class="text-amber-200">&lt;stdio.h&gt;</span>

<span class="text-sky-400">int</span> <span class="text-yellow-300">main</span>(<span class="text-sky-400">void</span>)
{
    <span class="text-yellow-300">printf</span>(<span class="text-emerald-300">"Hello, World!\n"</span>);
    <span class="text-sky-400">return</span> <span class="text-amber-300">0</span>;
}</code></pre>

                        {{-- شريط الترجمة والتنفيذ --}}
                        <div class="px-5 py-3 bg-slate-900/80 border-t border-slate-800/80 space-y-1 text-xs font-mono text-left"
                            dir="ltr">
                            <div class="text-slate-400">
                                <span class="text-yellow-400">$</span> gcc hello.c -o hello &amp;&amp; ./hello
                            </div>
                            <div class="text-emerald-400 font-bold">
                                Hello, World!
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- ═══════════════════════════════════════════ --}}
        {{-- 2. مميزات المنصة (3 كروت خفيفة)             --}}
        {{-- ═══════════════════════════════════════════ --}}
        <section class="relative py-12 px-4 sm:px-6 lg:px-8 border-t border-slate-800/60 bg-slate-950/40">
            <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="rounded-2xl bg-slate-900/60 border border-slate-800/80 p-6 space-y-2.5">
                    <div
                        class="w-10 h-10 rounded-xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center text-yellow-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">توثيق عربي منظّم</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        تقسيم واضح للمفاهيم والدوال المدمجة يسهّل عليك الوصول للمعلومة بسرعة وقت الشغل.
                    </p>
                </div>

                <div class="rounded-2xl bg-slate-900/60 border border-slate-800/80 p-6 space-y-2.5">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">أمثلة كود جاهزة</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        كل شرح مدعوم بصيغة برمجية (Syntax) واضحة ومرتبة باتجاهها الصحيح LTR لسهولة القراءة والنسخ.
                    </p>
                </div>

                <div class="rounded-2xl bg-slate-900/60 border border-slate-800/80 p-6 space-y-2.5">
                    <div
                        class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-white">سريع ومباشر</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        محتوى عملي بعيد عن الحشو، مصمم ليشتغل بسلاسة وسرعة عالية على الموبايل والكمبيوتر.
                    </p>
                </div>

            </div>
        </section>

   {{-- ═══════════════════════════════════════════ --}}
        {{-- 3. أحدث المقالات (كروت فاخرة)               --}}
        {{-- ═══════════════════════════════════════════ --}}
        <section id="latest-articles" class="relative py-20 lg:py-24 px-4 sm:px-6 lg:px-8 border-t border-slate-800/60">
            <div class="max-w-6xl mx-auto">

                {{-- رأس القسم --}}
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                    <div>
                        <span class="inline-flex items-center gap-2 text-yellow-400/90 font-mono text-xs tracking-widest mb-3" dir="ltr">
                            <span class="w-6 h-px bg-yellow-400/60"></span>
                            LATEST_ARTICLES
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                            أحدث المقالات المضافة
                        </h2>
                        <p class="text-slate-400 text-sm sm:text-base mt-2">
                            شروحات عملية وأفكار برمجية مكتوبة بعناية للمطور العربي.
                        </p>
                    </div>

                    <a href="{{ route('blog.main') }}"
                        class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900/80 hover:bg-slate-800 border border-slate-700/80 hover:border-yellow-500/40 text-sm font-bold text-slate-200 hover:text-yellow-300 transition-all duration-300 group focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-400">
                        <span>عرض كل المقالات</span>
                        <svg class="w-4 h-4 rtl:rotate-180 transform group-hover:-translate-x-1 transition-transform"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                @if ($latestPosts->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach ($latestPosts as $post)
                            <article
                                class="group relative rounded-2xl bg-gradient-to-b from-slate-900/90 to-[#0b101b] border border-slate-800/80 hover:border-yellow-500/40 shadow-[0_10px_30px_-15px_rgba(0,0,0,0.7)] hover:shadow-[0_20px_40px_-15px_rgba(234,179,8,0.12)] transition-all duration-300 hover:-translate-y-1 flex flex-col overflow-hidden">

                                {{-- خط ضوئي رفيع أعلى الكارت يظهر عند الـ Hover --}}
                                <div aria-hidden="true"
                                    class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-yellow-400/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10">
                                </div>

                                {{-- صورة المقال --}}
                                <a href="{{ route('blog.show', $post) }}" tabindex="-1" aria-hidden="true"
                                    class="relative block aspect-[16/10] w-full overflow-hidden bg-slate-950">
                                    @if ($post->image)
                                        <img src="{{ asset('storage/' . $post->image->file_path) }}"
                                            alt="{{ $post->image->alt_text ?: $post->title }}" loading="lazy" width="640"
                                            height="400"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                    @else
                                        <div
                                            class="w-full h-full relative flex flex-col items-center justify-center p-6 text-center bg-[#080c15]">
                                            <div aria-hidden="true"
                                                class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b18_1px,transparent_1px),linear-gradient(to_bottom,#1e293b18_1px,transparent_1px)] bg-[size:1.5rem_1.5rem]">
                                            </div>
                                            <div
                                                class="relative w-12 h-12 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center text-yellow-400 mb-3 group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                    aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                                </svg>
                                            </div>
                                            <span class="relative text-xs font-mono text-slate-400/90 line-clamp-1"
                                                dir="ltr">article.php</span>
                                        </div>
                                    @endif

                                    {{-- تدرج داكن ناعم يدمج الصورة مع خلفية الكارت --}}
                                    <div aria-hidden="true"
                                        class="absolute inset-0 bg-gradient-to-t from-[#0b101b] via-[#0b101b]/20 to-transparent opacity-90">
                                    </div>

                                    {{-- شارة "جديد" لأحدث مقال --}}
                                    @if ($loop->first)
                                        <span
                                            class="absolute top-3.5 right-3.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-yellow-400 text-slate-950 text-[11px] font-extrabold shadow-lg">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-950 animate-pulse"></span>
                                            جديد
                                        </span>
                                    @endif
                                </a>

                                {{-- محتوى الكارت --}}
                                <div class="p-6 pt-3 flex flex-col flex-grow">
                                    {{-- التاريخ --}}
                                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                                        <svg class="w-3.5 h-3.5 text-yellow-400/80" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <time datetime="{{ $post->created_at->toIso8601String() }}">
                                            {{ $post->created_at->diffForHumans() }}
                                        </time>
                                    </div>

                                    {{-- العنوان --}}
                                    <h3
                                        class="text-lg sm:text-[19px] font-bold text-white group-hover:text-yellow-400 transition-colors duration-200 mb-3 line-clamp-2 leading-snug">
                                        <a href="{{ route('blog.show', $post) }}"
                                            class="focus:outline-none focus-visible:underline">
                                            {{ $post->title }}
                                        </a>
                                    </h3>

                                    {{-- المقتطف --}}
                                    @if (!empty($post->content))
                                        <p class="text-slate-300/80 text-sm leading-relaxed mb-6 line-clamp-2 flex-grow">
                                            {{ Str::limit(strip_tags($post->content), 100) }}
                                        </p>
                                    @else
                                        <div class="flex-grow mb-4"></div>
                                    @endif

                                    {{-- تذييل الكارت --}}
                                    <div class="pt-4 border-t border-slate-800/70 flex items-center justify-between">
                                        <a href="{{ route('blog.show', $post) }}"
                                            class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-yellow-400 group-hover:text-yellow-300 transition-colors focus:outline-none focus-visible:underline">
                                            <span>اقرأ المقال</span>
                                            <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform duration-200"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </a>

                                        <span class="text-[11px] font-mono text-slate-500 group-hover:text-slate-400 transition-colors"
                                            dir="ltr">
                                            #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- زر عرض الكل للموبايل --}}
                    <div class="mt-10 text-center sm:hidden">
                        <a href="{{ route('blog.main') }}"
                            class="inline-flex items-center justify-center gap-2 w-full px-5 py-3 rounded-xl bg-slate-900 border border-slate-700 text-slate-200 text-sm font-bold">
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
        {{-- 4. تواصل أو اقتراح موضوع                    --}}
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
