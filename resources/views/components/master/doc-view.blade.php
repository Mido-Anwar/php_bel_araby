@php
    $sectionsPayload = [];
    $conceptsPayload = [];

    foreach ($technology->sections as $section) {
        $sectionsPayload[$section->id] = [
            'id' => $section->id,
            'title' => $section->title,
            'description' => $section->description ?? '',
        ];

        foreach ($section->concepts as $concept) {
            $conceptsPayload[$concept->id] = [
                'id' => $concept->id,
                'section_id' => $section->id,
                'title' => $concept->title,
                'description' => $concept->description ?? '',
                'type' => $concept->type,
                'syntax' => $concept->syntax ?? '',
                'return_type' => $concept->return_type ?? '',
            ];
        }
    }
@endphp

<div dir="rtl"
    class="min-h-[calc(100vh-80px)] bg-slate-950 text-slate-100 flex flex-col lg:flex-row overflow-hidden border-t border-slate-800/80"
    x-data="docViewer({
        sections: @js($sectionsPayload),
        concepts: @js($conceptsPayload)
    })">

    <!-- القائمة الجانبية للتنقل (Sidebar) -->
    <aside
        class="w-full lg:w-80 bg-slate-900/95 border-b lg:border-b-0 lg:border-l border-slate-800 p-5 sm:p-6 overflow-y-auto lg:max-h-[calc(100vh-80px)] backdrop-blur-md shrink-0">

        <!-- عنوان التكنولوجيا -->
        <div class="mb-6 pb-4 border-b border-slate-800/90 cursor-pointer group" @click="resetToTech()">
            <h2 dir="auto"
                class="text-xl font-extrabold p-2 bg-indigo-500/15 border border-indigo-400/30 text-indigo-100"
                text-white mt-1 group-hover:text-yellow-400 transition-colors break-words text-start">
                {{ strtoupper($technology->name) }}
            </h2>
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
                        <div class="space-y-2">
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
                                    :class="openSections[{{ $section->id }}] ? 'rotate-180 text-yellow-400' : ''"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="openSections[{{ $section->id }}]" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1.5"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="space-y-1 pr-3 border-r-2 border-slate-800 mr-2">

                                <ul class="space-y-1">
                                    @foreach ($concepts as $concept)
                                        <li>
                                            <button type="button"
                                                @click="showConcept({{ $concept->id }}, {{ $section->id }})"
                                                :class="activeConcept && activeConcept.id === {{ $concept->id }} &&
                                                    activeView === 'concept' ?
                                                    'bg-yellow-500/15 text-yellow-300 border-r-2 border-yellow-400 font-semibold' :
                                                    'text-slate-400 hover:text-yellow-300 hover:bg-slate-800/60'"
                                                class="w-full text-start px-3 py-1.5 rounded-lg text-xs transition-all flex items-center justify-between">
                                                <span dir="auto" class="truncate">{{ $concept->title }}</span>
                                            </button>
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
                        <div class="space-y-2">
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
                                    :class="openSections[{{ $section->id }}] ? 'rotate-180 text-blue-400' : ''"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="openSections[{{ $section->id }}]" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1.5"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="space-y-1 pr-3 border-r-2 border-slate-800 mr-2">

                                <ul class="space-y-1">
                                    @foreach ($functions as $func)
                                        <li>
                                            <button type="button"
                                                @click="showConcept({{ $func->id }}, {{ $section->id }})"
                                                :class="activeConcept && activeConcept.id === {{ $func->id }} &&
                                                    activeView === 'concept' ?
                                                    'bg-blue-500/15 text-blue-300 border-r-2 border-blue-400 font-semibold' :
                                                    'text-slate-400 hover:text-blue-300 hover:bg-slate-800/60'"
                                                class="w-full text-start px-3 py-1.5 rounded-lg text-xs transition-all flex items-center justify-between gap-2">
                                                <span class="truncate font-mono"
                                                    dir="ltr">{{ $func->title }}</span>
                                                <span
                                                    class="text-[10px] px-1.5 py-0.5 rounded bg-blue-500/10 text-blue-400 border border-blue-500/20 shrink-0">func</span>
                                            </button>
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

        <!-- خلفية جمالية خفيفة -->
        <div class="absolute top-10 left-10 w-72 h-72 bg-yellow-500/5 rounded-full blur-3xl pointer-events-none"></div>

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
                class="prose prose-invert prose-yellow max-w-none text-slate-300 text-base sm:text-lg leading-loose break-words bg-slate-900/70 p-5 sm:p-8 rounded-2xl border border-slate-800/90 shadow-lg">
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

            <!-- وصف القسم -->
            <template x-if="activeSection?.description && activeSection.description.trim() !== ''">
                <div
                    class="text-slate-300 text-base sm:text-lg leading-loose whitespace-pre-line break-words bg-slate-900/70 p-5 sm:p-8 rounded-2xl border border-slate-800/90 shadow-lg text-start">
                    <p x-text="activeSection.description" dir="auto" class="break-words"></p>
                </div>
            </template>

            <template x-if="!activeSection?.description || activeSection.description.trim() === ''">
                <div class="bg-slate-900/50 p-6 rounded-2xl border border-slate-800 text-slate-400 text-sm">
                    لا يوجد وصف تفصيلي لهذا القسم حالياً.
                </div>
            </template>
        </div>

        <!-- 3. شاشة عرض المفهوم أو الدالة (Concept View) -->
        <div x-show="activeView === 'concept'" x-cloak class="relative max-w-4xl mx-auto space-y-6">

            <div class="space-y-3 pb-4 border-b border-slate-800/80">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border"
                    :class="activeConcept?.type === 'function' ? 'bg-blue-500/10 text-blue-300 border-blue-500/25' :
                        'bg-yellow-500/10 text-yellow-300 border-yellow-500/25'"
                    x-text="activeConcept?.type === 'function' ? 'دالة (Function)' : 'مفهوم (Concept)'">
                </span>

                <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight break-words text-start"
                    :class="activeConcept?.type === 'function' ? 'font-mono' : ''"
                    :dir="activeConcept?.type === 'function' ? 'ltr' : 'auto'" x-text="activeConcept?.title"></h1>
            </div>

            <!-- صندوق الـ Syntax -->
            <template x-if="activeConcept?.syntax && activeConcept.syntax.trim() !== ''">
                <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-hidden shadow-md">
                    <div class="bg-slate-800/80 px-4 py-2.5 border-b border-slate-700/60 text-xs text-slate-300 font-mono flex justify-between items-center gap-3"
                        dir="ltr">
                        <span class="text-slate-400">Syntax / الصيغة البرمجية</span>
                        <span class="text-yellow-400 font-semibold truncate"
                            x-text="activeConcept?.return_type ? 'Returns: ' + activeConcept.return_type : ''"></span>
                    </div>
                    <pre class="p-4 sm:p-5 font-mono text-sm text-yellow-300 overflow-x-auto text-left leading-relaxed" dir="ltr"><code x-text="activeConcept.syntax"></code></pre>
                </div>
            </template>

            <!-- الوصف التفصيلي -->
            <div class="bg-slate-900/70 p-5 sm:p-8 rounded-2xl border border-slate-800/90 shadow-lg">
                <p dir="auto"
                    class="text-slate-300 text-base sm:text-lg leading-loose whitespace-pre-line break-words text-start"
                    x-text="activeConcept?.description"></p>
            </div>
        </div>

        <!-- 4. شاشة مقدمة الدوال المدمجة (Built-in Functions) -->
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
                class="prose prose-invert prose-blue max-w-none text-slate-300 text-base sm:text-lg leading-loose break-words bg-slate-900/70 p-5 sm:p-8 rounded-2xl border border-slate-800/90 shadow-lg space-y-4">
                <p>
                    <strong>الدوال المدمجة (Built-in Functions)</strong> هي مجموعة من الدوال الجاهزة والمبنية مسبقاً
                    داخل لغة البرمجة، وتأتي مُضمنة مع اللغة بشكل افتراضي، مما يتيح لك استخدامها مباشرة دون الحاجة
                    لتعريفها بنفسك أو تثبيت مكاتب خارجية.
                </p>
                <p>
                    تُقدم هذه الدوال حلولاً سريعة ومُحسّنة للمهام الشائعة، مثل معالجة النصوص، والتعامل مع المصفوفات،
                    وإجراء العمليات الحسابية والرياضية، والتعامل مع التواريخ وقواعد البيانات والملفات.
                </p>
                <p class="text-sm text-slate-400 pt-3 border-t border-slate-800/80">
                    💡 يمكنك استعراض دوال كل قسم والصيغة البرمجية (Syntax) الخاصة بها من خلال القوائم الموجودة بالجانب.
                </p>
            </div>
        </div>

    </main>
</div>

<!-- مكوّن Alpine.js النظيف لإدارة الحالة -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('docViewer', (config = {}) => ({
            activeView: 'tech',
            sections: config.sections || {},
            concepts: config.concepts || {},
            activeSection: null,
            activeConcept: null,
            openSections: {},

            init() {
                // افتح أول section مبدئيًا لو موجود
                const firstSection = Object.keys(this.sections)[0];
                if (firstSection) {
                    this.openSections[firstSection] = true;
                }
            },

            showSection(sectionId) {
                if (!this.sections[sectionId]) return;

                this.activeSection = this.sections[sectionId];
                this.activeView = 'section';
                this.openSections[sectionId] = true;
            },

            showConcept(conceptId, sectionId = null) {
                if (!this.concepts[conceptId]) return;

                this.activeConcept = this.concepts[conceptId];
                this.activeView = 'concept';

                // افتح الـ Section الأب تلقائيًا
                const parentSection = sectionId || this.concepts[conceptId].section_id;
                if (parentSection) {
                    this.openSections[parentSection] = true;
                    if (this.sections[parentSection]) {
                        this.activeSection = this.sections[parentSection];
                    }
                }
            },

            showFunctionsIntro() {
                this.activeView = 'functions';
                this.activeSection = null;
                this.activeConcept = null;
            },

            resetToTech() {
                this.activeView = 'tech';
                this.activeSection = null;
                this.activeConcept = null;
            },
        }));
    });
</script>
