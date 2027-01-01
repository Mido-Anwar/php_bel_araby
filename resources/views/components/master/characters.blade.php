{{-- مقولات عن العلم: سلايدر بيكسل آرت --}}
@php
    // [الاسم، المصدر، المقولة، لون غطاء الرأس، لون اللبس، لون اللحية أو الشعر]
    $quotes = [
        ['المتنبي', 'من شعره', 'وخيرُ جليسٍ في الزمانِ كتابُ', '#f8fafc', '#7c3aed', '#1f2937'],
        ['كونفوشيوس', 'المختارات', 'التعلّم من غير تفكير ضياع، والتفكير من غير تعلّم خطر.', '#1f2937', '#dc2626', '#d1d5db'],
        ['ابن الهيثم', 'الشكوك على بطليموس', 'على طالب الحقيقة أن يجعل نفسه خصمًا لكل ما ينظر فيه من كتب العلماء.', '#22c55e', '#0e7490', '#57361f'],
        ['سينيكا', 'رسائل إلى لوكيليوس', 'الناس يتعلّمون وهم يُعلّمون.', '#d6a84b', '#e5e7eb', '#9ca3af'],
        ['فرانسيس بيكون', 'تأملات مقدسة', 'المعرفة في ذاتها قوة.', '#111827', '#334155', '#92400e'],
    ];
    $art = ['....hhhh....', '...hhhhhh...', '..hhhhhhhh..', '..hssssssh..', '..skwsskws..', '..ssssssss..',
            '..dssddssd..', '..dddddddd..', '...dddddd...', '..bbbddbbb..', '.bbbbbbbbbb.', 'bbbbbbbbbbbb'];
@endphp



<section class="relative py-12 px-4 sm:px-6 lg:px-8 border-y border-slate-800/60 bg-slate-950/40">
    <div id="quotes" class="max-w-4xl mx-auto" style="font-family: 'Handjet', monospace">
        <div class="grid overflow-hidden border-4 border-slate-700 bg-slate-900 shadow-[8px_8px_0_#000]">
            @foreach ($quotes as [$name, $source, $text, $hat, $robe, $hair])
                <figure data-slide
                    class="col-start-1 row-start-1 flex flex-col sm:flex-row items-center gap-6 p-6 sm:p-10 transition duration-500 {{ $loop->first ? '' : 'opacity-0 invisible translate-x-8' }}">
                    <svg viewBox="0 0 12 12" shape-rendering="crispEdges" aria-hidden="true" class="w-28 h-28 sm:w-36 sm:h-36 shrink-0">
                        @foreach ($art as $y => $row)
                            @foreach (str_split($row) as $x => $c)
                                @if ($c !== '.')
                                    <rect x="{{ $x }}" y="{{ $y }}" width="1" height="1"
                                        fill="{{ ['h' => $hat, 's' => '#e0ac82', 'k' => '#000', 'w' => '#fff', 'd' => $hair, 'b' => $robe][$c] }}" />
                                @endif
                            @endforeach
                        @endforeach
                    </svg>
                    <div class="text-center sm:text-right">
                        <blockquote class="text-2xl sm:text-3xl font-bold text-white" style="font-family: 'Amiri', serif; line-height: 2.1">«{{ $text }}»</blockquote>
                        <figcaption class="mt-3 text-lg text-yellow-400">{{ $name }} <span class="text-slate-400">· {{ $source }}</span></figcaption>
                    </div>
                </figure>
            @endforeach
        </div>

        <div class="flex justify-center gap-2 mt-6">
            @foreach ($quotes as $quote)
                <button type="button" data-dot aria-label="مقولة {{ $quote[0] }}"
                    class="w-4 h-4 border-2 border-yellow-400 {{ $loop->first ? 'bg-yellow-400' : '' }}"></button>
            @endforeach
        </div>
    </div>
</section>

<script>
(() => {
    const root = document.getElementById('quotes');
    const slides = root.querySelectorAll('[data-slide]');
    const dots = root.querySelectorAll('[data-dot]');
    let current = 0, timer;

    const show = n => {
        current = n;
        slides.forEach((slide, i) => ['opacity-0', 'invisible', 'translate-x-8']
            .forEach(c => slide.classList.toggle(c, i !== n)));
        dots.forEach((dot, i) => dot.classList.toggle('bg-yellow-400', i === n));
    };
    const stop = () => clearInterval(timer);
    const play = () => {
        stop();
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            timer = setInterval(() => show((current + 1) % slides.length), 6000);
        }
    };

    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); play(); }));
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', play);
    play();
})();
</script>