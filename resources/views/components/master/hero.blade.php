{{-- 1. Hero: العنوان مكتوب كبرنامج C --}}
<section class="relative pt-14 pb-20 lg:pt-20 lg:pb-28 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto relative">
        <div aria-hidden="true"
            class="absolute -inset-px rounded-3xl bg-gradient-to-br from-yellow-400/60 via-slate-800 to-indigo-500/50"></div>

        <div dir="ltr" class="relative rounded-3xl bg-[#070a12] overflow-hidden shadow-[0_30px_80px_-20px_rgba(0,0,0,0.8)]">
            {{-- شريط النافذة --}}
            <div class="flex items-center gap-4 px-4 pt-3 bg-[#101624] border-b border-slate-800">
                <div class="flex gap-1.5 pb-3" aria-hidden="true">
                    <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                    <span class="w-3 h-3 rounded-full bg-amber-400/80"></span>
                    <span class="w-3 h-3 rounded-full bg-emerald-400/80"></span>
                </div>
                <span class="px-4 py-2 rounded-t-lg bg-[#070a12] border-t-2 border-yellow-400 text-xs font-mono text-slate-200">whiscrashow.c</span>
                <span dir="rtl" class="hidden sm:inline-flex items-center gap-2 ml-auto pb-3 text-xs text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    توثيق عربي مبسّط · من الأساسيات للاحتراف
                </span>
            </div>

            {{-- الكود --}}
            <div class="p-5 sm:p-10 font-mono text-xs sm:text-base leading-loose text-left text-slate-300">
                <div><span class="text-fuchsia-400">#include</span> <span class="text-amber-200">&lt;arabic.h&gt;</span></div>
                <div class="mt-4"><span class="text-sky-400">int</span> <span class="text-yellow-300">main</span>(<span class="text-sky-400">void</span>) {</div>

                <div class="ml-1.5 sm:ml-2 pl-3 sm:pl-8 border-l border-slate-800">
                    <h1 class="my-4 space-y-2 font-extrabold leading-snug text-2xl sm:text-4xl lg:text-5xl">
                        <span class="block">
                            <span class="block text-xs sm:text-base font-normal text-yellow-300">printf(</span>
                            <span class="text-emerald-400/60">"</span><bdi class="text-white font-sans">افهم لغات البرمجة</bdi><span class="text-emerald-400/60">"</span>
                        </span>
                        <span class="block">
                            <span class="text-emerald-400/60">"</span><bdi class="text-yellow-400 font-sans">بالعربي ومن الجذور</bdi><span class="text-emerald-400/60">"</span><span class="text-xs sm:text-base font-normal text-slate-400">);</span>
                        </span>
                    </h1>

                    <div class="text-slate-500">/*</div>
                    <p dir="rtl" class="max-w-2xl px-3 font-sans text-sm sm:text-lg leading-relaxed text-slate-400 text-right">
                        منصة عربية متخصصة في تبسيط توثيق لغات البرمجة، الدوال المدمجة، والمفاهيم الأساسية اللي قام عليها عالم السوفت وير، بأسلوب مباشر وأمثلة كود واضحة.
                    </p>
                    <div class="text-slate-500">*/</div>

                    <div class="mt-3 break-words">
                        <span class="text-sky-400">char</span> *stack[] = {<span class="text-emerald-300">"C", "PHP", "Laravel", "MySQL", "JavaScript"</span>};
                    </div>
                    <div><span class="text-sky-400">return</span> <span class="text-amber-300">0</span>;<span aria-hidden="true" class="inline-block w-2 h-4 ml-1 align-middle bg-yellow-400 animate-pulse"></span></div>
                </div>
                <div>}</div>
            </div>

            {{-- الطرفية: الأزرار --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 sm:px-10 py-5 bg-slate-900/80 border-t border-slate-800">
                <span class="font-mono text-xs text-slate-400 sm:mr-auto"><span class="text-yellow-400">$</span> gcc whiscrashow.c &amp;&amp; ./a.out</span>
                <a dir="rtl" href="#latest-articles"
                    class="inline-flex justify-center px-6 py-3.5 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-slate-950 font-extrabold text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300">
                    ▶ تصفّح أحدث المقالات
                </a>
                <a dir="rtl" href="{{ route('blog.main') }}"
                    class="inline-flex justify-center px-6 py-3.5 rounded-xl border border-slate-700 hover:bg-slate-800 text-slate-100 font-bold text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                    كل الشروحات
                </a>
            </div>
        </div>
    </div>
</section>