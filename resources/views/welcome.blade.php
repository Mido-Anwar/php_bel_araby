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

        <x-master.hero />

        <x-master.characters />

        {{-- 3. أحدث المقالات --}}
        <section id="latest-articles" class="relative py-20 lg:py-24 px-4 sm:px-6 lg:px-8 border-t border-slate-800/60">
            <div class="max-w-6xl mx-auto">

                {{-- رأس القسم --}}
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                    <div>
                        <span
                            class="inline-flex items-center gap-2 text-yellow-400/90 font-mono text-xs tracking-widest mb-3"
                            dir="ltr">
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

                                <div aria-hidden="true"
                                    class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-yellow-400/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10">
                                </div>

                                {{-- صورة المقال --}}
                                <a href="{{ route('blog.show', $post) }}" tabindex="-1" aria-hidden="true"
                                    class="relative block aspect-[16/10] w-full overflow-hidden bg-slate-950">
                                    @if ($post->image)
                                        <img src="{{ asset('storage/' . $post->image->file_path) }}"
                                            alt="{{ $post->image->alt_text ?: $post->title }}" loading="lazy"
                                            width="640" height="400"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                    @else
                                        <div
                                            class="w-full h-full relative flex flex-col items-center justify-center p-6 text-center bg-[#080c15]">
                                            <div aria-hidden="true"
                                                class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b18_1px,transparent_1px),linear-gradient(to_bottom,#1e293b18_1px,transparent_1px)] bg-[size:1.5rem_1.5rem]">
                                            </div>
                                            <div
                                                class="relative w-12 h-12 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center text-yellow-400 mb-3 group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.8" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                                </svg>
                                            </div>
                                            <span class="relative text-xs font-mono text-slate-400/90 line-clamp-1"
                                                dir="ltr">article.php</span>
                                        </div>
                                    @endif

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

                                    <h3
                                        class="text-lg sm:text-[19px] font-bold text-white group-hover:text-yellow-400 transition-colors duration-200 mb-3 line-clamp-2 leading-snug">
                                        <a href="{{ route('blog.show', $post) }}"
                                            class="focus:outline-none focus-visible:underline">
                                            {{ $post->title }}
                                        </a>
                                    </h3>

                                    @if (!empty($post->content))
                                        <p
                                            class="text-slate-300/80 text-sm leading-relaxed mb-6 line-clamp-2 flex-grow">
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
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </a>

                                        <span
                                            class="text-[11px] font-mono text-slate-500 group-hover:text-slate-400 transition-colors"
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

        {{-- 4. تواصل أو اقتراح موضوع --}}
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
