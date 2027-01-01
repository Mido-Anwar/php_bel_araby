<x-master-layout :title="$title">
    <div dir="rtl"
        class="min-h-[calc(100vh-80px)] py-12 px-4 sm:px-6 lg:px-8 bg-slate-950 bg-[radial-gradient(ellipse_at_top,rgba(234,179,8,0.10),transparent_60%)] text-slate-100 flex justify-center">

        <!-- حاوية المقال الرئيسية -->
        <article
            class="relative max-w-4xl w-full min-w-0 overflow-hidden bg-gradient-to-b from-slate-900/90 to-slate-900/70 border border-slate-700/70 rounded-3xl p-6 sm:p-10 shadow-2xl shadow-black/40 ring-1 ring-white/5 backdrop-blur-sm">

            <!-- خط ذهبي أعلى الكارت -->
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-l from-transparent via-yellow-400 to-transparent"></div>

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
                class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-8 break-words text-transparent bg-clip-text bg-gradient-to-b from-white to-slate-300">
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
            <div
                class="prose prose-invert prose-yellow max-w-none border-b border-yellow-700/50 break-words overflow-hidden
                    text-slate-300 text-base sm:text-lg leading-loose
                    prose-headings:text-yellow-400 prose-headings:font-bold
                    prose-h2:text-2xl prose-h2:mt-8 prose-h2:mb-4 prose-h2:pr-3 prose-h2:border-r-4 prose-h2:border-yellow-400
                    prose-h3:text-xl prose-h3:mt-6 prose-h3:mb-3
                    prose-p:my-4
                    prose-ul:my-4 prose-ul:pr-6
                    prose-ol:my-4 prose-ol:pr-6
                    prose-li:my-1 prose-li:marker:text-yellow-400
                    prose-blockquote:border-r-4 prose-blockquote:border-l-0 prose-blockquote:border-yellow-400
                    prose-blockquote:pr-4 prose-blockquote:italic prose-blockquote:bg-yellow-500/5 prose-blockquote:rounded-l-xl
                    prose-code:text-yellow-300 prose-code:bg-slate-800 prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded prose-code:before:content-[''] prose-code:after:content-[''] prose-code:break-words
                    prose-pre:bg-transparent prose-pre:p-0 prose-pre:m-0 prose-pre:overflow-x-auto prose-pre:max-w-full
                    [&_pre]:[direction:ltr] [&_pre]:text-left
                    prose-a:text-yellow-400 prose-a:underline prose-a:underline-offset-4 prose-a:break-all
                    prose-img:rounded-xl prose-img:my-6 prose-img:max-w-full prose-img:h-auto prose-img:mx-auto
                    prose-table:border prose-table:border-slate-700 prose-table:block prose-table:overflow-x-auto
                    prose-th:bg-slate-800 prose-th:p-3
                    prose-td:p-3 prose-td:border prose-td:border-slate-700">
                {!! $post->parsed_content !!}
            </div>

            <!-- مقالات السلسلة -->
            @if ($seriesPosts->isNotEmpty())
                <div
                    class="my-10 rounded-2xl border border-slate-700/80 bg-gradient-to-br from-slate-800/70 to-slate-900/60 p-5 sm:p-6 overflow-hidden shadow-lg">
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
                                        class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl bg-yellow-500/10 border border-yellow-500/40 text-yellow-300 font-semibold text-sm sm:text-base">
                                        <span class="flex items-center gap-3 min-w-0">
                                            <span
                                                class="w-6 h-6 shrink-0 rounded-full bg-yellow-400 text-slate-950 text-xs font-bold flex items-center justify-center">
                                                {{ $item->series_order ?? $loop->iteration }}
                                            </span>
                                            <span class="break-words min-w-0">{{ $item->title }}</span>
                                        </span>
                                        <span class="text-xs font-normal text-yellow-400/90 shrink-0">أنت هنا</span>
                                    </div>
                                @else
                                    <a href="{{ route('blog.show', $item->slug) }}"
                                        class="group flex items-center gap-3 px-4 py-2.5 rounded-xl border border-transparent hover:border-slate-700 hover:bg-slate-800 text-slate-300 hover:text-yellow-300 transition-colors text-sm sm:text-base">
                                        <span
                                            class="w-6 h-6 shrink-0 rounded-full bg-slate-700 group-hover:bg-yellow-400 group-hover:text-slate-950 transition-colors text-slate-200 text-xs font-bold flex items-center justify-center">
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