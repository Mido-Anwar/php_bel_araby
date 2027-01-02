<x-master-layout :title="$title">
    <div dir="rtl"
        class="min-h-[calc(100vh-80px)] py-12 px-4 sm:px-6 lg:px-8 bg-slate-950 bg-[radial-gradient(ellipse_at_top,rgba(234,179,8,0.10),transparent_60%)] text-slate-100 flex justify-center">

        <!-- حاوية المقال الرئيسية -->
        <article
            class="relative max-w-4xl w-full min-w-0 overflow-hidden bg-gradient-to-b from-slate-900/90 to-slate-900/70 border border-slate-700/70 rounded-3xl p-6 sm:p-10 shadow-2xl shadow-black/40 ring-1 ring-white/5 backdrop-blur-sm">

            <!-- خط ذهبي أعلى الكارت -->
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-l from-transparent via-yellow-400 to-transparent">
            </div>

            <!-- زر العودة إلى المدونة -->
            <div class="mb-8">
                <a href="{{ route('blog.main') }}"
                    class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium text-yellow-400 hover:text-slate-950 hover:bg-yellow-400 hover:border-yellow-400 transition-colors bg-slate-800/80 px-4 py-2 rounded-full border border-slate-700">
                    &rarr; العودة إلى المدونة
                </a>
            </div>

            <!-- معلومات المقال -->
            <div
                class="flex items-center justify-between flex-wrap gap-4 mb-6 text-xs sm:text-sm text-slate-400 border-b border-slate-800 pb-4">
                <div class="flex items-center gap-2 flex-wrap">
                    @if ($post->series_slug)
                        <span
                            class="px-3 py-1 rounded-full bg-yellow-500/10 text-yellow-400 font-medium border border-yellow-500/30 break-words">
                            {{ $post->series_slug }}
                            @if ($post->series_order)
                                #{{ $post->series_order }}
                            @endif
                        </span>
                        <span class="text-yellow-500/60">•</span>
                    @endif
                    <span>📅 نُشر {{ $post->created_at->diffForHumans() }}</span>
                </div>
                <span class="px-3 py-1 rounded-full bg-slate-800/70 border border-slate-700/70">
                    ⏱ {{ $post->reading_time ?? '5 دقائق للقراءة' }}
                </span>
            </div>

            <!-- عنوان المقال -->
            <h1 dir="{{ textDir($post->title) }}"
                class="text-2xl sm:text-4xl my-2 lg:text-5xl font-extrabold tracking-tight leading-tight mb-8 break-words text-transparent bg-clip-text bg-gradient-to-b from-white to-slate-300">
                {{ $post->title }}
            </h1>

            <!-- صورة المقال: بحجمها الطبيعي وتصغر على الشاشات الصغيرة -->
            @if ($post->image)
                <figure class="mb-10 flex justify-center">
                    <img src="{{ asset('storage/' . $post->image->file_path) }}"
                        alt="{{ $post->image->alt_text ?? $post->title }}" loading="lazy"
                        class="block max-w-full h-auto rounded-2xl border border-slate-700/70 shadow-xl shadow-black/40">
                </figure>
            @endif

            <!-- محتوى المقال -->
            <div class="doc-content prose prose-invert max-w-none text-base sm:text-lg lg:text-xl leading-relaxed
    prose-headings:text-[#f3cb02] prose-headings:font-serif
    prose-a:text-[#218a55] hover:prose-a:text-[#218a55]/80
    prose-strong:text-white
    prose-blockquote:border-s-4 prose-blockquote:border-[#b59a6c] prose-blockquote:bg-[#b59a6c]/5 prose-blockquote:py-4 prose-blockquote:px-6 prose-blockquote:rounded-r-2xl prose-blockquote:text-slate-200
    prose-table:border prose-table:border-[#353e43] prose-table:rounded-xl prose-table:overflow-hidden
    prose-th:bg-[#1a1d21] prose-th:text-[#218a55] prose-th:border-[#353e43] prose-th:p-4
    prose-td:border prose-td:border-[#353e43] prose-td:p-4
    prose-ul:my-6 prose-ul:pr-6 prose-ol:my-6 prose-ol:pr-6 prose-li:my-2 prose-li:marker:text-[#218a55]"
                dir="auto">
                {!! $post->parsed_content !!}
            </div>

            <!-- مقالات السلسلة: تنقل السابق/التالي + كروت السلسلة القابلة للطي -->
            @if ($seriesPosts->isNotEmpty())
                @php
                    $currentIndex = $seriesPosts->search(fn($item) => $item->id === $post->id);
                    $prevPost =
                        $currentIndex !== false && $currentIndex > 0
                            ? $seriesPosts->values()->get($currentIndex - 1)
                            : null;
                    $nextPost = $currentIndex !== false ? $seriesPosts->values()->get($currentIndex + 1) : null;
                @endphp

                <div x-data="{ showAll: false }" class="mt-12 pt-8 border-t border-slate-800 space-y-6">

                    {{-- 1. كارتَي التنقل السريع (السابق والتالي) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if ($prevPost)
                            <a href="{{ route('blog.show', $prevPost->slug) }}"
                                class="group p-4 rounded-2xl bg-slate-800/50 border border-slate-700/70 hover:border-yellow-500/50 hover:bg-slate-800/90 transition-all flex flex-col justify-between gap-2">
                                <span class="text-xs text-slate-400 flex items-center gap-1.5">
                                    <span
                                        class="text-yellow-400 transition-transform group-hover:translate-x-1">&rarr;</span>
                                    <span>المقال السابق</span>
                                </span>
                                <span
                                    class="text-sm sm:text-base font-bold text-slate-100 group-hover:text-yellow-400 transition-colors line-clamp-2">
                                    {{ $prevPost->title }}
                                </span>
                            </a>
                        @else
                            <div class="hidden sm:block"></div>
                        @endif

                        @if ($nextPost)
                            <a href="{{ route('blog.show', $nextPost->slug) }}"
                                class="group p-4 rounded-2xl bg-gradient-to-l from-yellow-500/10 to-slate-800/50 border border-yellow-500/30 hover:border-yellow-400 hover:bg-slate-800/90 transition-all flex flex-col justify-between gap-2 text-left"
                                dir="auto">
                                <span class="text-xs text-yellow-400/90 flex items-center justify-end gap-1.5 w-full"
                                    dir="rtl">
                                    <span>المقال التالي</span>
                                    <span class="transition-transform group-hover:-translate-x-1">&larr;</span>
                                </span>
                                <span
                                    class="text-sm sm:text-base font-bold text-white group-hover:text-yellow-300 transition-colors line-clamp-2 w-full text-right"
                                    dir="rtl">
                                    {{ $nextPost->title }}
                                </span>
                            </a>
                        @endif
                    </div>

                    {{-- 2. شريط فتح/إغلاق كروت السلسلة كاملة --}}
                    <div class="rounded-2xl border border-slate-700/60 bg-slate-900/50 overflow-hidden">
                        <button type="button" @click="showAll = !showAll"
                            class="w-full px-5 py-4 flex items-center justify-between gap-3 text-right hover:bg-slate-800/50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <span
                                    class="px-2.5 py-1 rounded-lg bg-yellow-500/10 text-yellow-400 border border-yellow-500/25 text-xs font-bold shrink-0">
                                    {{ $seriesPosts->count() }} دروس
                                </span>
                                <span class="text-sm sm:text-base font-bold text-slate-200 truncate">
                                    سلسلة: {{ $post->series_slug }}
                                </span>
                            </div>
                            <span class="text-xs text-slate-400 flex items-center gap-1.5 shrink-0">
                                <span x-text="showAll ? 'إخفاء القائمة' : 'عرض كل الدروس'"></span>
                                <svg class="w-4 h-4 transition-transform duration-200"
                                    :class="showAll ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>

                        {{-- 3. شبكة الكروت (تظهر عند الضغط) --}}
                        <div x-show="showAll" x-transition x-cloak class="p-4 pt-2 border-t border-slate-800/80">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach ($seriesPosts as $item)
                                    @if ($item->id === $post->id)
                                        <div
                                            class="relative p-3.5 rounded-xl bg-yellow-500/10 border border-yellow-500/40 flex flex-col justify-between gap-2">
                                            <div class="flex items-center justify-between">
                                                <span
                                                    class="w-6 h-6 rounded-md bg-yellow-400 text-slate-950 text-xs font-extrabold flex items-center justify-center">
                                                    {{ $item->series_order ?? $loop->iteration }}
                                                </span>
                                                <span class="text-[11px] font-bold text-yellow-400">تقرأه الآن</span>
                                            </div>
                                            <p class="text-sm font-bold text-yellow-300 leading-snug line-clamp-2">
                                                {{ $item->title }}
                                            </p>
                                        </div>
                                    @else
                                        <a href="{{ route('blog.show', $item->slug) }}"
                                            class="group p-3.5 rounded-xl bg-slate-800/50 border border-slate-700/60 hover:border-yellow-500/40 hover:bg-slate-800 transition-all flex flex-col justify-between gap-2">
                                            <div class="flex items-center justify-between">
                                                <span
                                                    class="w-6 h-6 rounded-md bg-slate-700 group-hover:bg-yellow-400 group-hover:text-slate-950 text-slate-300 text-xs font-bold flex items-center justify-center transition-colors">
                                                    {{ $item->series_order ?? $loop->iteration }}
                                                </span>
                                            </div>
                                            <p
                                                class="text-sm font-medium text-slate-300 group-hover:text-white leading-snug line-clamp-2 transition-colors">
                                                {{ $item->title }}
                                            </p>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            @endif
        </article>

    </div>
</x-master-layout>
