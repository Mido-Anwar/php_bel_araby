@php
    use Illuminate\Support\Str;

    $sectionsPayload = [];
    foreach ($technology->sections as $section) {
        $sectionsPayload[$section->id] = [
            'id' => $section->id,
            'title' => $section->title,
            'description' => $section->description ? Str::markdown(html_entity_decode($section->description)) : '',
        ];
    }
@endphp

<div dir="rtl"
    class="min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 flex flex-col lg:flex-row overflow-hidden border-t border-slate-800/80"
    x-data="docViewer({
        sections: @js($sectionsPayload),
        conceptUrlTemplate: '{{ route('docs.concepts.show', ['concept' => '__ID__']) }}',
        techUrl: '{{ route('docs.show', $technology->slug) }}',
        techName: @js($technology->name),
        initialConcept: @js($initialConcept ?? null)
    })">

    <!-- القائمة الجانبية للتنقل (Sidebar) -->
    <aside
        class="w-full lg:w-80 bg-slate-900/95 border-b lg:border-b-0 lg:border-l border-slate-800 p-5 sm:p-6 overflow-y-auto lg:max-h-[calc(100vh-80px)] backdrop-blur-md shrink-0">

        <!-- عنوان التكنولوجيا -->
        <div class="mb-5 pb-4 border-b border-slate-800/90 cursor-pointer group" @click="resetToTech()">
            <h2 dir="auto"
                class="text-xl font-extrabold p-2 bg-indigo-500/15 border border-indigo-400/30 text-indigo-100
                 mt-1 group-hover:text-yellow-400 transition-colors break-words text-start">
                {{ strtoupper($technology->name) }}
            </h2>
        </div>

        <!-- خانة البحث الفوري -->
        <div class="mb-6 relative">
            <input type="text"
                x-model="searchQuery"
                placeholder="ابحث عن دالة أو مفهوم..."
                class="w-full pl-9 pr-10 py-2.5 rounded-xl bg-slate-800/90 border border-slate-700/80 text-sm text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-yellow-400 focus:border-yellow-400/60 transition-all" />

            <!-- أيقونة العدسة -->
            <svg class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>

            <!-- زر مسح البحث (X) يظهر فقط عند الكتابة -->
            <button type="button"
                x-show="searchQuery.trim() !== ''"
                @click="clearSearch()"
                x-cloak
                class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-yellow-400 text-xs font-bold cursor-pointer">
                ✕
            </button>
        </div>

        {{-- 1. المفاهيم (Concepts) --}}
        <div class="mb-8">
            <h3 class="text-sm font-bold text-yellow-400 mb-4 flex items-center gap-2">
                <span class="w-1 h-4 rounded-full bg-yellow-400 shrink-0"></span>
                <span>المفاهيم (Concepts)</span>
            </h3>

            <div class="space-y-3.5">
                @foreach ($technology->sections as $section)
                    @php
                        $concepts = $section->concepts->where('type', '!=', 'function');
                    @endphp

                    @if ($concepts->count() > 0)
                        <div class="space-y-2"
                            x-show="sectionHasMatches(@js($concepts->pluck('title')->values()))">
                            <button type="button" @click="showSection({{ $section->id }})"
                                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-slate-800/80 text-slate-100 border border-slate-700/60 hover:bg-slate-800 hover:border-yellow-400/40 hover:text-yellow-400 transition-all duration-200 shadow-sm text-start"
                                :class="activeSection && activeSection.id === {{ $section->id }} && activeView === 'section' ?
                                    'ring-1 ring-yellow-400 border-yellow-400/60 bg-slate-800 text-yellow-400' : ''">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 shrink-0"></span>
                                    <span dir="auto"
                                        class="truncate text-sm font-medium">{{ $section->title }}</span>
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-200 shrink-0 ms-2"
                                    :class="openSections[{{ $section->id }}] || searchQuery.trim() !== '' ? 'rotate-180 text-yellow-400' : ''"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="openSections[{{ $section->id }}] || searchQuery.trim() !== ''" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1.5"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="space-y-1 pr-3 border-r-2 border-slate-800 mr-2">

                                <ul class="space-y-1">
                                    @foreach ($concepts as $concept)
                                        @php
                                            $conceptUrl = route('docs.show', [$technology->slug, $concept->slug]);
                                        @endphp
                                        <li x-show="matchesSearch(@js($concept->title))">
                                            <a href="{{ $conceptUrl }}"
                                                @click.prevent="showConcept({{ $concept->id }}, {{ $section->id }}, '{{ $conceptUrl }}')"
                                                :class="activeConceptId === {{ $concept->id }} &&
                                                    activeView === 'concept' ?
                                                    'bg-yellow-500/15 text-yellow-300 border-r-2 border-yellow-400 font-semibold' :
                                                    'text-slate-400 hover:text-yellow-300 hover:bg-slate-800/60'"
                                                class="w-full text-start px-3 py-1.5 rounded-lg text-xs transition-all flex items-center justify-between">
                                                <span dir="auto" class="truncate">{{ $concept->title }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- 2. الدوال (Functions) --}}
        <div>
            <h3 @click="showFunctionsIntro()"
                class="text-sm font-bold text-blue-400 mb-4 flex items-center gap-2 cursor-pointer hover:text-blue-300 transition-colors group select-none">
                <span
                    class="w-1 h-4 rounded-full bg-blue-400 group-hover:scale-y-110 transition-transform shrink-0"></span>
                <span>الدوال (Functions)</span>
            </h3>

            <div class="space-y-3.5">
                @foreach ($technology->sections as $section)
                    @php
                        $functions = $section->concepts->where('type', 'function');
                    @endphp

                    @if ($functions->count() > 0)
                        <div class="space-y-2"
                            x-show="sectionHasMatches(@js($functions->pluck('title')->values()))">
                            <button type="button" @click="showSection({{ $section->id }})"
                                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-slate-800/80 text-slate-100 border border-slate-700/60 hover:bg-slate-800 hover:border-blue-400/40 hover:text-blue-400 transition-all duration-200 shadow-sm text-start"
                                :class="activeSection && activeSection.id === {{ $section->id }} &&
                                    activeView === 'section' ?
                                    'ring-1 ring-blue-400 border-blue-400/60 bg-slate-800 text-blue-400' : ''">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400 shrink-0"></span>
                                    <span dir="auto"
                                        class="truncate text-sm font-medium">{{ $section->title }}</span>
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transform transition-transform duration-200 shrink-0 ms-2"
                                    :class="openSections[{{ $section->id }}] || searchQuery.trim() !== '' ? 'rotate-180 text-blue-400' : ''"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="openSections[{{ $section->id }}] || searchQuery.trim() !== ''" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1.5"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="space-y-1 pr-3 border-r-2 border-slate-800 mr-2">

                                <ul class="space-y-1">
                                    @foreach ($functions as $func)
                                        @php
                                            $funcUrl = route('docs.show', [$technology->slug, $func->slug]);
                                        @endphp
                                        <li x-show="matchesSearch(@js($func->title))">
                                            <a href="{{ $funcUrl }}"
                                                @click.prevent="showConcept({{ $func->id }}, {{ $section->id }}, '{{ $funcUrl }}')"
                                                :class="activeConceptId === {{ $func->id }} &&
                                                    activeView === 'concept' ?
                                                    'bg-blue-500/15 text-blue-300 border-r-2 border-blue-400 font-semibold' :
                                                    'text-slate-400 hover:text-blue-300 hover:bg-slate-800/60'"
                                                class="w-full text-start px-3 py-1.5 rounded-lg text-xs transition-all flex items-center justify-between gap-2">
                                                <span class="truncate font-mono"
                                                    dir="ltr">{{ $func->title }}</span>
                                                <span
                                                    class="text-[10px] px-1.5 py-0.5 rounded bg-blue-500/10 text-blue-400 border border-blue-500/20 shrink-0">func</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </aside>

    <!-- منطقة عرض المحتوى الرئيسية -->
    <main
        class="flex-1 min-w-0 px-4 py-6 sm:px-8 sm:py-10 lg:px-12 lg:py-12 overflow-y-auto lg:max-h-[calc(100vh-80px)] bg-slate-950 relative">

        <div class="absolute top-10 left-10 w-72 h-72 bg-gray-350 rounded-full blur-3xl pointer-events-none"></div>

        <!-- 1. الشاشة الافتراضية (وصف التكنولوجيا) -->
        <div x-show="activeView === 'tech'" class="relative max-w-4xl mx-auto space-y-6">
            <div class="space-y-3 pb-4 border-b border-slate-800/80">
                <h1 dir="{{ textDir($technology) }}" class="tracking-tight text-start">
                    <span
                        class="inline-flex items-center gap-2.5 px-4 py-1.5 sm:px-5 sm:py-2 rounded-2xl bg-yellow-500/10 border border-yellow-500/25 text-yellow-300 text-2xl sm:text-4xl font-extrabold leading-tight">
                        {{ strtoupper($technology->name) }}
                    </span>
                </h1>
            </div>

            <div
                class="doc-content prose prose-invert prose-yellow max-w-none text-slate-200 text-base sm:text-lg leading-loose break-words bg-[#1e2430] p-5 sm:p-8 rounded-2xl border border-slate-700/80 shadow-xl">
                {!! $technology->parsed_content !!}
            </div>
        </div>

        <!-- 2. شاشة عرض القسم (Section View) -->
        <div x-show="activeView === 'section'" x-cloak class="relative max-w-4xl mx-auto space-y-6">
            <div class="space-y-3 pb-4 border-b border-slate-800/80">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border bg-yellow-500/10 text-yellow-300 border-yellow-500/25">
                    قسم (Section)
                </span>

                <h1 dir="auto"
                    class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight break-words text-start"
                    x-text="activeSection?.title"></h1>
            </div>

            <template x-if="activeSection?.description && activeSection.description.trim() !== ''">
                <div dir="auto"
                    class="doc-content prose prose-invert prose-yellow max-w-none text-slate-200 text-base sm:text-lg leading-loose break-words bg-[#1e2430] p-5 sm:p-8 rounded-2xl border border-slate-700/80 shadow-xl text-start"
                    x-html="activeSection.description">
                </div>
            </template>

            <template x-if="!activeSection?.description || activeSection.description.trim() === ''">
                <div class="bg-[#1e2430] p-6 rounded-2xl border border-slate-700/80 text-slate-300 text-sm">
                    لا يوجد وصف تفصيلي لهذا القسم حالياً.
                </div>
            </template>
        </div>

        <!-- 3. شاشة عرض المفهوم أو الدالة (Concept View) -->
        <div x-show="activeView === 'concept'" x-cloak class="relative max-w-4xl mx-auto space-y-6">

            <div x-show="isLoading"
                class="bg-[#1e2430] p-8 rounded-2xl border border-slate-700/80 animate-pulse space-y-4">
                <div class="h-6 w-28 bg-slate-700 rounded-full"></div>
                <div class="h-10 w-64 bg-slate-700 rounded-lg"></div>
                <div class="h-4 w-full bg-slate-700/70 rounded"></div>
                <div class="h-4 w-5/6 bg-slate-700/70 rounded"></div>
                <div class="h-32 w-full bg-slate-900 rounded-xl border border-slate-700"></div>
            </div>

            <div x-show="errorMessage && !isLoading"
                class="bg-red-500/10 border border-red-500/30 text-red-300 p-5 rounded-2xl text-sm">
                <span x-text="errorMessage"></span>
            </div>

            <template x-if="!isLoading && activeConcept && !errorMessage">
                <div class="space-y-6">
                    <div class="space-y-3 pb-4 border-b border-slate-800/80">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border"
                            :class="activeConcept.type === 'function' ? 'bg-blue-500/10 text-blue-300 border-blue-500/25' :
                                'bg-yellow-500/10 text-yellow-300 border-yellow-500/25'"
                            x-text="activeConcept.type === 'function' ? 'دالة (Function)' : 'مفهوم (Concept)'">
                        </span>

                        <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight break-words text-start"
                            :class="activeConcept.type === 'function' ? 'font-mono' : ''"
                            :dir="activeConcept.type === 'function' ? 'ltr' : 'auto'" x-text="activeConcept.title">
                        </h1>
                    </div>

                    <template x-if="activeConcept.syntax && activeConcept.syntax.trim() !== ''">
                        <div class="rounded-xl border border-slate-700/80 overflow-hidden shadow-md bg-[#282c34]">
                            <div class="bg-[#1e222a] px-4 py-2.5 border-b border-[#333842] text-xs text-slate-300 font-mono flex justify-between items-center gap-3"
                                dir="ltr">
                                <span class="text-slate-400">Syntax / الصيغة البرمجية</span>
                                <div class="flex items-center gap-3">
                                    <span class="text-yellow-400 font-semibold truncate"
                                        x-text="activeConcept.return_type ? 'Returns: ' + activeConcept.return_type : ''"></span>
                                    <button type="button"
                                        @click="copyText(activeConcept.syntax, $event.currentTarget)"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs bg-slate-700/70 hover:bg-slate-600 text-slate-200 border border-slate-600/60 transition-colors cursor-pointer">
                                        <span>نسخ</span>
                                    </button>
                                </div>
                            </div>
                            <pre class="p-4 sm:p-5 font-mono text-sm overflow-x-auto text-left leading-relaxed !bg-[#282c34] !m-0" dir="ltr"><code class="language-php" x-text="activeConcept.syntax"></code></pre>
                        </div>
                    </template>

                    <div class="bg-[#1e2430] p-5 sm:p-8 rounded-2xl border border-slate-700/80 shadow-xl">
                        <div dir="auto"
                            class="doc-content prose prose-invert prose-blue max-w-none text-slate-200 text-base sm:text-lg leading-loose break-words text-start"
                            x-html="activeConcept.description">
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- 4. شاشة مقدمة الدوال المدمجة -->
        <div x-show="activeView === 'functions'" x-cloak class="relative max-w-4xl mx-auto space-y-6">
            <div class="space-y-3 pb-4 border-b border-slate-800/80">
                <span
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/25 text-blue-300 text-xs font-semibold">
                    دليل الدوال المدمجة (Built-in Functions)
                </span>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight break-words leading-snug">
                    ما هي الدوال المدمجة (Built-in Functions)؟
                </h1>
            </div>

            <div
                class="doc-content prose prose-invert prose-blue max-w-none text-slate-200 text-base sm:text-lg leading-loose break-words bg-[#1e2430] p-5 sm:p-8 rounded-2xl border border-slate-700/80 shadow-xl space-y-4">
                <p>
                    <strong>الدوال المدمجة (Built-in Functions)</strong> هي مجموعة من الدوال الجاهزة والمبنية مسبقاً
                    داخل لغة البرمجة، وتأتي مُضمنة مع اللغة بشكل افتراضي، مما يتيح لك استخدامها مباشرة دون الحاجة
                    لتعريفها بنفسك أو تثبيت مكاتب خارجية.
                </p>
                <p>
                    تُقدم هذه الدوال حلولاً سريعة ومُحسّنة للمهام الشائعة، مثل معالجة النصوص، والتعامل مع المصفوفات،
                    وإجراء العمليات الحسابية والرياضية، والتعامل مع التواريخ وقواعد البيانات والملفات.
                </p>
                <p class="text-sm text-slate-400 pt-3 border-t border-slate-700/80">
                    💡 يمكنك استعراض دوال كل قسم والصيغة البرمجية (Syntax) الخاصة بها من خلال القوائم الموجودة بالجانب.
                </p>
            </div>
        </div>

    </main>
</div>