<x-master-layout :title="$title">
    <div dir="rtl"
        class="min-h-[calc(100vh-80px)] py-12 px-4 sm:px-6 lg:px-8 bg-slate-950 text-slate-100 flex justify-center">

        <!-- حاوية المقال الرئيسية -->
        <article
            class="max-w-4xl w-full overflow-hidden bg-slate-900/80 border border-slate-700/70 rounded-3xl p-6 sm:p-10 shadow-xl backdrop-blur-sm">

            <!-- زر العودة إلى المدونة -->
            <div class="mb-8">
                <a href="{{ route('blog.main') }}"
                    class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium text-yellow-400 hover:text-yellow-300 transition-colors bg-slate-800/80 px-4 py-2 rounded-full border border-slate-700">
                    &larr; العودة إلى المدونة
                </a>
            </div>

            <!-- معلومات المقال (السلسلة إن وجدت / التاريخ) -->
            <div
                class="flex items-center justify-between flex-wrap gap-4 mb-6 text-xs sm:text-sm text-slate-400 border-b border-slate-800 pb-4">
                <div class="flex items-center gap-2 flex-wrap">
                    @if ($post->series_slug)
                        <span
                            class="px-3 py-1 rounded-md bg-yellow-500/10 text-yellow-400 font-medium border border-yellow-500/20 break-words">
                            {{ $post->series_slug }}
                            @if ($post->series_order)
                                #{{ $post->series_order }}
                            @endif
                        </span>
                        <span>•</span>
                    @endif
                    <span>نُشر {{ $post->created_at->diffForHumans() }}</span>
                </div>
                <span>{{ $post->reading_time ?? '5 دقائق للقراءة' }}</span>
            </div>

            <!-- عنوان المقال مع دعم الاتجاه الذكي -->
            <h1 dir="{{ textDir($post->title) }}"
                style="align-self: {{ textDir($post->title) == 'rtl' ? 'flex-start' : 'flex-end' }};"
                class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight mb-8 break-words">
                {{ $post->title }}
            </h1>

            <!-- صورة المقال البارزة (Featured Image) -->
            @if ($post->image)
                <div
                    class="mb-10 rounded-2xl overflow-hidden border border-slate-800 shadow-lg bg-slate-800 max-h-[500px] flex items-center justify-center">
                    <img src="{{ asset('storage/' . $post->image->file_path) }}" alt="{{ $post->image->alt_text }}"
                        loading="lazy" class="w-full h-auto rounded-lg object-cover">
                </div>
            @endif


            <!-- محتوى المقال -->
            <div
                class="prose prose-invert prose-yellow max-w-none border-b border-yellow-700  break-words overflow-hidden
    text-slate-300 text-base sm:text-lg leading-loose
    prose-headings:text-yellow-400 prose-headings:font-bold
    prose-h2:text-2xl prose-h2:mt-8 prose-h2:mb-4
    prose-h3:text-xl prose-h3:mt-6 prose-h3:mb-3
    prose-p:my-4
    prose-ul:my-4 prose-ul:pr-6
    prose-ol:my-4 prose-ol:pr-6
    prose-li:my-1
    prose-blockquote:border-r-4 prose-blockquote:border-yellow-400
    prose-blockquote:pr-4 prose-blockquote:italic

    /* تخصيص الأكواد الصغيرة داخل السطر (Inline Code) */
    prose-code:text-yellow-300 prose-code:bg-slate-800 prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded prose-code:before:content-[''] prose-code:after:content-[''] prose-code:break-words

    /* إلغاء خلفية الـ pre الافتراضية لترك المجال لثيم Prism مع دعم التمرير الأفقي */
    prose-pre:bg-transparent prose-pre:p-0 prose-pre:m-0 prose-pre:overflow-x-auto prose-pre:max-w-full

    prose-a:text-yellow-400 prose-a:underline prose-a:break-all
    prose-img:rounded-xl prose-img:my-6
    prose-table:border prose-table:border-slate-700 prose-table:block prose-table:overflow-x-auto
    prose-th:bg-slate-800 prose-th:p-3
    prose-td:p-3 prose-td:border prose-td:border-slate-700">
                {!! $post->parsed_content !!}
            </div>

            <!-- مقالات السلسلة (تظهر فقط إذا كان المقال ضمن سلسلة) -->
            @if ($seriesPosts->isNotEmpty())
                <div class="my-10 rounded-2xl border border-slate-700/80 bg-slate-800/50 p-5 sm:p-6 overflow-hidden">
                    <div
                        class="flex items-center justify-between flex-wrap gap-2 mb-4 pb-3 border-b border-slate-700/70">
                        <h2
                            class="text-base sm:text-lg font-bold text-yellow-400 flex items-center gap-2 break-words min-w-0">
                            <span>📚</span>
                            <span>مقالات سلسلة: {{ $post->series_slug }}</span>
                        </h2>
                        <span
                            class="text-xs text-slate-400 bg-slate-900/70 px-3 py-1 rounded-full border border-slate-700 shrink-0">
                            {{ $seriesPosts->count() }} مقالات
                        </span>
                    </div>

                    <ol class="space-y-2">
                        @foreach ($seriesPosts as $item)
                            <li>
                                @if ($item->id === $post->id)
                                    <div
                                        class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl bg-yellow-500/10 border border-yellow-500/30 text-yellow-300 font-semibold text-sm sm:text-base">
                                        <span class="flex items-center gap-3 min-w-0">
                                            <span
                                                class="w-6 h-6 shrink-0 rounded-full bg-yellow-400 text-slate-950 text-xs font-bold flex items-center justify-center">
                                                {{ $item->series_order ?? $loop->iteration }}
                                            </span>
                                            <span class="break-words min-w-0">{{ $item->title }}</span>
                                        </span>
                                        <span class="text-xs font-normal text-yellow-400/90 shrink-0">
                                            أنت هنا
                                        </span>
                                    </div>
                                @else
                                    <a href="{{ route('blog.show', $item->slug) }}"
                                        class="flex items-center gap-3 px-4 py-2.5 rounded-xl border border-transparent hover:border-slate-700 hover:bg-slate-800 text-slate-300 hover:text-yellow-300 transition-colors text-sm sm:text-base">
                                        <span
                                            class="w-6 h-6 shrink-0 rounded-full bg-slate-700 text-slate-200 text-xs font-bold flex items-center justify-center">
                                            {{ $item->series_order ?? $loop->iteration }}
                                        </span>
                                        <span class="break-words min-w-0">{{ $item->title }}</span>
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </article>

    </div>
</x-master-layout>
