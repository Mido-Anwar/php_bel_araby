<x-master-layout :title="$title">
    <div dir="rtl"
        class="relative min-h-screen overflow-hidden bg-[#090d16] text-slate-100 selection:bg-yellow-500 selection:text-slate-950 font-sans">

        {{-- خلفية شبكية هادية --}}
        <div aria-hidden="true"
            class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b14_1px,transparent_1px),linear-gradient(to_bottom,#1e293b14_1px,transparent_1px)] bg-[size:3rem_3rem] pointer-events-none">
        </div>

        {{-- إضاءات خلفية ناعمة --}}
        <div aria-hidden="true"
            class="absolute -top-24 right-1/4 w-[480px] h-[300px] max-w-full bg-yellow-500/10 rounded-full blur-[120px] pointer-events-none">
        </div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">

            {{-- رأس صفحة المدونة --}}
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 pb-8 border-b border-slate-800/70">
                <div>
                    <span class="inline-flex items-center gap-2 text-yellow-400/90 font-mono text-xs tracking-widest mb-3"
                        dir="ltr">
                        <span class="w-6 h-px bg-yellow-400/60"></span>
                        BLOG_ARCHIVE
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                        المقالات والشروحات
                    </h1>
                    <p class="text-slate-400 text-sm sm:text-base mt-2">
                        تصفّح جميع المقالات البرمجية والشروحات العملية المنشورة على المنصة.
                    </p>
                </div>

                @if ($posts->total() > 0)
                    <div
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900/80 border border-slate-800 text-xs font-semibold text-slate-300 self-start sm:self-auto">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>{{ $posts->total() }} مقال</span>
                    </div>
                @endif
            </div>

            {{-- شبكة الكروت --}}
            @if ($posts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach ($posts as $post)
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
                                    {{-- Fallback فاخر للمقالات بدون صورة --}}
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

                                {{-- شارة الحالة (منشور / مسودة) --}}
                                <div class="absolute top-3.5 right-3.5 z-10">
                                    @if ($post->is_published)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[11px] font-bold backdrop-blur-md shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                            منشور
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-[11px] font-bold backdrop-blur-md shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                            مسودة
                                        </span>
                                    @endif
                                </div>
                            </a>

                            {{-- محتوى الكارت --}}
                            <div class="p-6 pt-3 flex flex-col flex-grow">
                                {{-- التاريخ --}}
                                @if ($post->created_at)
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
                                @endif

                                {{-- عنوان المقال --}}
                                <h2
                                    class="text-lg sm:text-[19px] font-bold text-white group-hover:text-yellow-400 transition-colors duration-200 mb-3 line-clamp-2 leading-snug">
                                    <a href="{{ route('blog.show', $post) }}"
                                        class="focus:outline-none focus-visible:underline">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                {{-- المقتطف (لو حقل content متوفر) --}}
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

                {{-- ترقيم الصفحات (Pagination) --}}
                @if ($posts->hasPages())
                    <div class="mt-14 pt-6 border-t border-slate-800/70" dir="ltr">
                        {{ $posts->links() }}
                    </div>
                @endif
            @else
                {{-- حالة عدم وجود مقالات --}}
                <div class="py-20 text-center bg-slate-900/40 rounded-2xl border border-slate-800/80">
                    <div
                        class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center text-yellow-400">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-white mb-2">لا توجد مقالات منشورة حالياً</h2>
                    <p class="text-slate-400 text-sm">تابعنا قريباً، جاري تجهيز شروحات جديدة.</p>
                </div>
            @endif

        </div>
    </div>
</x-master-layout>
