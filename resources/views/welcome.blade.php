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
{{-- 1. Retro Console Radio Schematic Hero      --}}
{{-- ═══════════════════════════════════════════ --}}
<section class="relative min-h-[calc(100vh-80px)] flex items-center py-6 sm:py-10 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-6xl mx-auto">

        {{-- شاشة الكونسول الرئيسية --}}
        <div
            class="relative rounded-2xl bg-[#070a12] border border-yellow-500/30 shadow-[0_0_55px_rgba(234,179,8,0.14)] overflow-hidden font-mono flex flex-col">

            {{-- شريط علوي بأسلوب الأتاري --}}
            <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3 bg-[#101624] border-b border-yellow-500/15"
                dir="ltr">
                <div class="flex items-center gap-2" aria-hidden="true">
                    <span class="w-3 h-3 rounded-full bg-rose-500/80 inline-block"></span>
                    <span class="w-3 h-3 rounded-full bg-amber-400/80 inline-block"></span>
                    <span class="w-3 h-3 rounded-full bg-emerald-400/80 inline-block"></span>
                    <span class="ml-2 text-[11px] text-slate-400 tracking-wider hidden sm:inline">
                        RF-SCHEMATIC // AM-DETECTOR
                    </span>
                </div>

                <div class="text-xs sm:text-sm text-yellow-400 font-bold tracking-widest flex items-center gap-2">
                    <span class="text-emerald-400" aria-hidden="true">[⚡]</span>
                    <span>RADIO_CIRCUIT.SCH</span>
                </div>

                <div class="text-xs text-amber-300/90 font-semibold tracking-wider">
                    9V DC · RF/AF
                </div>
            </div>

            {{-- جسم الشاشة: المخطط الإلكتروني الكامل --}}
            <div class="relative p-4 sm:p-6 lg:p-8 bg-[#060911] text-slate-200 flex-1 flex flex-col justify-between gap-4">

                {{-- شريط معلومات أعلى الدائرة --}}
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs border-b border-slate-800/80 pb-3"
                    dir="rtl">
                    <div class="flex items-center gap-2 text-emerald-400">
                        <span class="text-yellow-400 font-bold">&gt;_</span>
                        <span class="font-bold text-slate-100">دائرة راديو استقبال AM بكاشف ومضخم صوتي (9V)</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 text-[11px] text-slate-400" dir="ltr">
                        <span class="text-sky-400">L1: 240µH</span>
                        <span class="text-amber-300">VC1: 10–365pF</span>
                        <span class="text-emerald-400">D1: 1N34A (Ge)</span>
                        <span class="text-fuchsia-400">Q1: BC547</span>
                    </div>
                </div>

                {{-- مخطط الدائرة الإلكترونية (SVG واضح ومقاسه مضبوط للشاشة) --}}
                <div class="w-full rounded-xl bg-[#090e1a] border border-slate-800/90 p-2 sm:p-4 overflow-x-auto">
                    <svg viewBox="0 0 960 410" class="w-full h-auto min-h-[270px] sm:min-h-[340px] max-h-[58vh] select-none"
                        role="img" aria-label="مخطط دائرة إلكترونية لراديو AM يتكون من هوائي ودائرة توليف LC وكاشف ومضخم صوتي ومكبر صوت">

                        <defs>
                            {{-- شبكة خلفية خفيفة شبيهة بأوراق المخططات --}}
                            <pattern id="gridPattern" width="20" height="20" patternUnits="userSpaceOnUse">
                                <path d="M 20 0 L 0 0 0 20" fill="none" stroke="#1e293b" stroke-width="0.6" opacity="0.45" />
                            </pattern>
                        </defs>

                        {{-- خلفية الشبكة --}}
                        <rect width="960" height="410" fill="url(#gridPattern)" rx="8" />

                        {{-- تسميات المراحل --}}
                        <text x="120" y="28" fill="#38bdf8" font-size="12" font-weight="bold" text-anchor="middle">1. ANTENNA &amp; TUNING (LC)</text>
                        <text x="410" y="28" fill="#facc15" font-size="12" font-weight="bold" text-anchor="middle">2. AM DETECTOR &amp; RF FILTER</text>
                        <text x="715" y="28" fill="#c084fc" font-size="12" font-weight="bold" text-anchor="middle">3. AUDIO AMP &amp; SPEAKER</text>

                        {{-- فواصل مراحل خفيفة --}}
                        <line x1="255" y1="42" x2="255" y2="375" stroke="#1e293b" stroke-dasharray="4 4" />
                        <line x1="565" y1="42" x2="565" y2="375" stroke="#1e293b" stroke-dasharray="4 4" />

                        {{-- خط الأرضي المشترك (GND) أسفل الدائرة --}}
                        <line x1="55" y1="355" x2="900" y2="355" stroke="#475569" stroke-width="2.5" />
                        <text x="72" y="376" fill="#94a3b8" font-size="11" font-weight="bold">GND (0V)</text>

                        {{-- ══ المرحلة 1: الهوائي ودائرة التوليف LC ══ --}}
                        {{-- الهوائي ANT --}}
                        <line x1="75" y1="52" x2="75" y2="115" stroke="#38bdf8" stroke-width="2.2" />
                        <line x1="55" y1="52" x2="95" y2="52" stroke="#38bdf8" stroke-width="2.2" />
                        <line x1="61" y1="61" x2="89" y2="61" stroke="#38bdf8" stroke-width="2" />
                        <line x1="67" y1="70" x2="83" y2="70" stroke="#38bdf8" stroke-width="1.8" />
                        <text x="75" y="45" fill="#7dd3fc" font-size="11" font-weight="bold" text-anchor="middle">ANT</text>

                        {{-- فرع الملف L1 --}}
                        <line x1="75" y1="115" x2="135" y2="115" stroke="#38bdf8" stroke-width="2.2" />
                        <path d="M 135 115
                                 A 10 10 0 0 1 155 115
                                 A 10 10 0 0 1 175 115
                                 A 10 10 0 0 1 195 115
                                 A 10 10 0 0 1 215 115"
                            fill="none" stroke="#38bdf8" stroke-width="2.4" />
                        <text x="175" y="96" fill="#7dd3fc" font-size="11" font-weight="bold" text-anchor="middle">L1 (240µH)</text>
                        <line x1="215" y1="115" x2="295" y2="115" stroke="#38bdf8" stroke-width="2.2" />

                        {{-- مكثف التوليف المتغير VC1 بالتوازي مع L1 --}}
                        <line x1="135" y1="115" x2="135" y2="185" stroke="#38bdf8" stroke-width="2" />
                        <line x1="215" y1="115" x2="215" y2="185" stroke="#38bdf8" stroke-width="2" />
                        <line x1="135" y1="185" x2="167" y2="185" stroke="#facc15" stroke-width="2" />
                        <line x1="183" y1="185" x2="215" y2="185" stroke="#facc15" stroke-width="2" />
                        <line x1="167" y1="167" x2="167" y2="203" stroke="#facc15" stroke-width="2.6" />
                        <line x1="183" y1="167" x2="183" y2="203" stroke="#facc15" stroke-width="2.6" />
                        {{-- سهم التغيير للمكثف VC1 --}}
                        <line x1="150" y1="212" x2="200" y2="158" stroke="#fbbf24" stroke-width="1.8" />
                        <polygon points="203,155 194,158 199,164" fill="#fbbf24" />
                        <text x="175" y="226" fill="#fde047" font-size="11" font-weight="bold" text-anchor="middle">VC1 (TUNING)</text>

                        {{-- توصيل الطرف السفلي لدائرة LC إلى GND --}}
                        <line x1="175" y1="226" x2="175" y2="355" stroke="#475569" stroke-width="2" />
                        <circle cx="175" cy="355" r="4" fill="#94a3b8" />

                        {{-- ══ المرحلة 2: كاشف AM (ديود جرمانيوم D1) ومرشح التردد العالي ══ --}}
                        {{-- الديود D1 (1N34A) --}}
                        <line x1="295" y1="115" x2="335" y2="115" stroke="#facc15" stroke-width="2.2" />
                        <polygon points="335,103 335,127 359,115" fill="none" stroke="#facc15" stroke-width="2.4" />
                        <line x1="359" y1="103" x2="359" y2="127" stroke="#facc15" stroke-width="2.6" />
                        <line x1="359" y1="115" x2="425" y2="115" stroke="#facc15" stroke-width="2.2" />
                        <text x="347" y="92" fill="#fde047" font-size="11" font-weight="bold" text-anchor="middle">D1 (1N34A)</text>

                        {{-- مكثف تنعيم RF: C1 (470pF) إلى GND --}}
                        <circle cx="385" cy="115" r="3.5" fill="#facc15" />
                        <line x1="385" y1="115" x2="385" y2="162" stroke="#34d399" stroke-width="2" />
                        <line x1="371" y1="162" x2="399" y2="162" stroke="#34d399" stroke-width="2.4" />
                        <line x1="371" y1="171" x2="399" y2="171" stroke="#34d399" stroke-width="2.4" />
                        <line x1="385" y1="171" x2="385" y2="355" stroke="#475569" stroke-width="2" />
                        <circle cx="385" cy="355" r="4" fill="#94a3b8" />
                        <text x="425" y="170" fill="#6ee7b7" font-size="10.5" font-weight="bold">C1 (470pF)</text>

                        {{-- مقاومة الحمل R1 (47kΩ) إلى GND --}}
                        <circle cx="425" cy="115" r="3.5" fill="#facc15" />
                        <line x1="425" y1="115" x2="425" y2="205" stroke="#facc15" stroke-width="2" />
                        <polyline points="425,205 416,211 434,220 416,229 434,238 416,247 425,253"
                            fill="none" stroke="#fbbf24" stroke-width="2.2" />
                        <line x1="425" y1="253" x2="425" y2="355" stroke="#475569" stroke-width="2" />
                        <circle cx="425" cy="355" r="4" fill="#94a3b8" />
                        <text x="442" y="233" fill="#fde047" font-size="10.5" font-weight="bold">R1 (47k)</text>

                        {{-- مكثف اقتران صوتي C2 (0.1µF) نحو المضخم --}}
                        <line x1="425" y1="115" x2="482" y2="115" stroke="#34d399" stroke-width="2.2" />
                        <line x1="482" y1="101" x2="482" y2="129" stroke="#34d399" stroke-width="2.4" />
                        <line x1="491" y1="101" x2="491" y2="129" stroke="#34d399" stroke-width="2.4" />
                        <line x1="491" y1="115" x2="640" y2="115" stroke="#34d399" stroke-width="2.2" />
                        <text x="486" y="90" fill="#6ee7b7" font-size="10.5" font-weight="bold" text-anchor="middle">C2 (0.1µF)</text>

                        {{-- ══ المرحلة 3: مصدر التغذية 9V + ترانزستور Q1 + مكبر الصوت ══ --}}
                        {{-- بطارية 9V DC --}}
                        <text x="640" y="54" fill="#f87171" font-size="11" font-weight="bold" text-anchor="middle">+9V DC</text>
                        <line x1="640" y1="60" x2="640" y2="74" stroke="#f87171" stroke-width="2.2" />
                        <line x1="622" y1="74" x2="658" y2="74" stroke="#f87171" stroke-width="2.8" />
                        <line x1="630" y1="82" x2="650" y2="82" stroke="#fca5a5" stroke-width="2" />
                        <line x1="640" y1="82" x2="640" y2="115" stroke="#f87171" stroke-width="2" />

                        {{-- مقاومة انحياز القاعدة R2 (1MΩ) --}}
                        <line x1="640" y1="115" x2="640" y2="155" stroke="#c084fc" stroke-width="2" />
                        <polyline points="640,155 631,161 649,170 631,179 649,188 631,197 640,203"
                            fill="none" stroke="#c084fc" stroke-width="2.2" />
                        <line x1="640" y1="203" x2="640" y2="230" stroke="#c084fc" stroke-width="2" />
                        <text x="658" y="182" fill="#d8b4fe" font-size="10.5" font-weight="bold">R2 (1M)</text>

                        {{-- ترانزستور NPN: Q1 (BC547) --}}
                        <circle cx="688" cy="238" r="28" fill="#0b1120" stroke="#c084fc" stroke-width="2" />
                        <line x1="640" y1="238" x2="678" y2="238" stroke="#c084fc" stroke-width="2.2" />
                        <line x1="678" y1="223" x2="678" y2="253" stroke="#e9d5ff" stroke-width="3" />
                        {{-- المجمع (Collector) لأعلى --}}
                        <line x1="678" y1="230" x2="700" y2="216" stroke="#c084fc" stroke-width="2.2" />
                        <line x1="700" y1="216" x2="700" y2="135" stroke="#c084fc" stroke-width="2.2" />
                        {{-- الباعث (Emitter) لأسفل نحو GND --}}
                        <line x1="678" y1="246" x2="700" y2="260" stroke="#c084fc" stroke-width="2.2" />
                        <polygon points="700,260 691,258 695,251" fill="#c084fc" />
                        <line x1="700" y1="260" x2="700" y2="355" stroke="#475569" stroke-width="2" />
                        <circle cx="700" cy="355" r="4" fill="#94a3b8" />
                        <text x="724" y="242" fill="#e9d5ff" font-size="11" font-weight="bold">Q1 (BC547)</text>

                        {{-- مقاومة المجمع RC (1kΩ) من +9V إلى المجمع --}}
                        <line x1="640" y1="115" x2="700" y2="115" stroke="#f87171" stroke-width="2" />
                        <circle cx="700" cy="115" r="3.5" fill="#f87171" />
                        <polyline points="700,115 691,120 709,126 700,135" fill="none" stroke="#f87171" stroke-width="2" />
                        <text x="718" y="128" fill="#fca5a5" font-size="10.5" font-weight="bold">RC (1k)</text>

                        {{-- مكثف إخراج للسماعة C3 (10µF) --}}
                        <line x1="700" y1="216" x2="785" y2="216" stroke="#38bdf8" stroke-width="2.2" />
                        <line x1="785" y1="202" x2="785" y2="230" stroke="#38bdf8" stroke-width="2.4" />
                        <line x1="794" y1="202" x2="794" y2="230" stroke="#38bdf8" stroke-width="2.4" />
                        <line x1="794" y1="216" x2="835" y2="216" stroke="#38bdf8" stroke-width="2.2" />
                        <text x="790" y="192" fill="#7dd3fc" font-size="10.5" font-weight="bold" text-anchor="middle">C3 (10µF)</text>

                        {{-- مكبر الصوت (Speaker 8Ω) --}}
                        <rect x="835" y="192" width="20" height="48" rx="3" fill="#1e293b" stroke="#34d399" stroke-width="2" />
                        <polygon points="855,192 882,174 882,258 855,240" fill="rgba(52,211,153,0.12)" stroke="#34d399" stroke-width="2.2" />
                        <line x1="882" y1="216" x2="882" y2="355" stroke="#475569" stroke-width="2" />
                        <circle cx="882" cy="355" r="4" fill="#94a3b8" />
                        <text x="868" y="278" fill="#6ee7b7" font-size="11" font-weight="bold" text-anchor="middle">SPK (8Ω)</text>
                    </svg>
                </div>

                {{-- سطر الحالة السفلي داخل شاشة الكونسول --}}
                <div class="flex flex-wrap items-center justify-between gap-3 text-xs pt-1" dir="rtl">
                    <div class="flex items-center gap-2 text-emerald-400">
                        <span class="text-yellow-400 font-bold">&gt;</span>
                        <span class="text-slate-300">اضبط المكثف المتغير <code class="text-amber-300">VC1</code> لالتقاط الإشارة ومرّر الصوت عبر <code class="text-fuchsia-300">Q1</code> إلى السماعة.</span>
                        <span class="inline-block w-2 h-4 bg-yellow-400 align-middle mr-1" aria-hidden="true"></span>
                    </div>
                </div>

            </div>

            {{-- شريط سفلي للانتقال --}}
            <div
                class="px-5 sm:px-8 py-3.5 bg-[#0d1220] border-t border-yellow-500/15 flex flex-wrap items-center justify-between gap-4">
                <div class="text-xs text-slate-400 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block" aria-hidden="true"></span>
                    <span class="text-slate-300">مخطط عملي مبسّط · جاهز للتنفيذ</span>
                </div>

                <a href="{{ route('blog.main') }}"
                    class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-lg bg-yellow-400 hover:bg-yellow-300 text-slate-950 text-xs sm:text-sm font-extrabold tracking-wide transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0d1220]">
                    <span aria-hidden="true">&gt;_</span>
                    <span>تصفّح المقالات</span>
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
