{{-- مقولات عن العلم: سلايدر بيكسل آرت (نسخة البرودكشن المحصّنة) --}}
@php
    // [الاسم، المصدر، المقولة، لون غطاء الرأس، لون اللبس، لون اللحية أو الشعر]
    $quotes = [
        ['المتنبي', 'من شعره', 'وخيرُ جليسٍ في الزمانِ كتابُ', '#f8fafc', '#7c3aed', '#1f2937'],
        [
            'كونفوشيوس',
            'المختارات',
            'التعلّم من غير تفكير ضياع، والتفكير من غير تعلّم خطر.',
            '#1f2937',
            '#dc2626',
            '#d1d5db',
        ],
        [
            'ابن الهيثم',
            'الشكوك على بطليموس',
            'على طالب الحقيقة أن يجعل نفسه خصمًا لكل ما ينظر فيه من كتب العلماء.',
            '#22c55e',
            '#0e7490',
            '#57361f',
        ],
        ['سينيكا', 'رسائل إلى لوكيليوس', 'الناس يتعلّمون وهم يُعلّمون.', '#d6a84b', '#e5e7eb', '#9ca3af'],
        ['فرانسيس بيكون', 'تأملات مقدسة', 'المعرفة في ذاتها قوة.', '#111827', '#334155', '#92400e'],
    ];

    $art = [
        '....hhhh....',
        '...hhhhhh...',
        '..hhhhhhhh..',
        '..hssssssh..',
        '..skwsskws..',
        '..ssssssss..',
        '..dssddssd..',
        '..dddddddd..',
        '...dddddd...',
        '..bbbddbbb..',
        '.bbbbbbbbbb.',
        'bbbbbbbbbbbb',
    ];

    $paletteBase = [
        's' => '#e0ac82',
        'k' => '#000000',
        'w' => '#ffffff',
    ];
@endphp

<section dir="rtl" class="relative py-12 px-4 sm:px-6 lg:px-8 border-y border-slate-800/60 bg-slate-950/40">
    <div id="quotes-slider" class="max-w-4xl mx-auto" style="font-family: 'Handjet', monospace">
        {{-- إطار السلايدر الرئيسي --}}
        <div
            class="relative overflow-hidden border-4 border-slate-700 bg-slate-900 shadow-[8px_8px_0_#000] min-h-[240px] sm:min-h-[210px] grid">
            @foreach ($quotes as [$name, $source, $text, $hat, $robe, $hair])
                @php
                    $colors = array_merge($paletteBase, [
                        'h' => $hat,
                        'd' => $hair,
                        'b' => $robe,
                    ]);
                @endphp
                
                <figure data-slide aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                    class="col-start-1 row-start-1 w-full flex flex-col sm:flex-row items-center justify-center sm:justify-start gap-6 p-6 sm:p-10 transition-all duration-500 ease-out {{ $loop->first ? 'opacity-100 translate-x-0 pointer-events-auto z-10' : 'opacity-0 translate-x-8 pointer-events-none z-0' }}">
                    {{-- شخصية بيكسل آرت بأبعاد صريحة محمية --}}
                    <div class="shrink-0 w-28 h-28 sm:w-36 sm:h-36 flex items-center justify-center">
                        <svg viewBox="0 0 12 12" width="144" height="144" shape-rendering="crispEdges"
                            aria-hidden="true" class="w-full h-full block">
                            @foreach ($art as $y => $row)
                                @foreach (str_split($row) as $x => $c)
                                    @if ($c !== '.')
                                        <rect x="{{ $x }}" y="{{ $y }}" width="1"
                                            height="1" fill="{{ $colors[$c] }}" />
                                    @endif
                                @endforeach
                            @endforeach
                        </svg>
                    </div>

                    {{-- نص المقولة --}}
                    <div class="text-center sm:text-right flex-1">
                        <blockquote class="text-2xl sm:text-3xl font-bold text-white"
                            style="font-family: 'Amiri', serif; line-height: 2.0;">
                            «{{ $text }}»
                        </blockquote>
                        <figcaption class="mt-3 text-lg text-yellow-400">
                            {{ $name }}
                            <span class="text-slate-400">· {{ $source }}</span>
                        </figcaption>
                    </div>
                </figure>
            @endforeach
        </div>

        {{-- أزرار التنقل (النقاط) --}}
        <div class="flex items-center justify-center gap-3 mt-6" role="tablist" aria-label="التنقل بين المقولات">
            @foreach ($quotes as $index => $quote)
                <button type="button" data-dot role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    aria-label="مقولة {{ $quote[0] }}"
                    class="w-4 h-4 border-2 border-yellow-400 transition-colors duration-200 cursor-pointer {{ $loop->first ? 'bg-yellow-400' : 'bg-transparent hover:bg-yellow-400/30' }}"></button>
            @endforeach
        </div>
    </div>
</section>

<script>
    (() => {
        const root = document.getElementById('quotes-slider');
        if (!root) return;

        const slides = root.querySelectorAll('[data-slide]');
        const dots = root.querySelectorAll('[data-dot]');
        if (!slides.length) return;

        let current = 0;
        let timer = null;

        const activeSlideClasses = ['opacity-100', 'translate-x-0', 'pointer-events-auto', 'z-10'];
        const inactiveSlideClasses = ['opacity-0', 'translate-x-8', 'pointer-events-none', 'z-0'];

        const show = (index) => {
            current = index;

            slides.forEach((slide, i) => {
                const isActive = i === index;
                slide.setAttribute('aria-hidden', String(!isActive));
                activeSlideClasses.forEach(c => slide.classList.toggle(c, isActive));
                inactiveSlideClasses.forEach(c => slide.classList.toggle(c, !isActive));
            });

            dots.forEach((dot, i) => {
                const isActive = i === index;
                dot.setAttribute('aria-selected', String(isActive));
                dot.classList.toggle('bg-yellow-400', isActive);
                dot.classList.toggle('bg-transparent', !isActive);
            });
        };

        const stop = () => {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        };

        const play = () => {
            stop();
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                timer = setInterval(() => show((current + 1) % slides.length), 6000);
            }
        };

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                show(i);
                play();
            });
        });

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', play);

        play();
    })();
</script>
