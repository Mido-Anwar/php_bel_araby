<?php

namespace App\Http\Controllers;

use App\Models\Concept;
use App\Models\Technology;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Mews\Purifier\Facades\Purifier;

class LearnReferenceController extends Controller
{
    private const CACHE_TTL = 3600;

    /**
     * عرض صفحة التقنية بالتوثيق الخاص بها.
     *
     * @param string $technology (slug التقنية القادم من الراوتر)
     * @return View
     */
    public function show(string $technology): View
    {
        $cacheKey = "technology.show.{$technology}";

        $technologyModel = Cache::remember(
            $cacheKey,
            self::CACHE_TTL,
            function () use ($technology) {
                $tech = Technology::where('slug', $technology)
                    ->where('is_published', true)
                    ->with([
                        'sections' => fn ($query) => $query
                            ->select('id', 'technology_id', 'title', 'slug', 'description')
                            ->orderBy('id'),
                        // نجلب البيانات الخفيفة فقط للقائمة الجانبية (بدون description)
                        'sections.concepts' => fn ($query) => $query
                            ->select('id', 'section_id', 'title', 'slug', 'type')
                            ->orderBy('type')
                            ->orderBy('id'),
                    ])
                    ->firstOrFail();

                // التنظيف هنا للتقنية والأقسام فقط
                $this->sanitizeTechnologyContent($tech);

                return $tech;
            }
        );

        return view('docs.main', [
            'technology'   => $technologyModel,
            'title'        => $technologyModel->name,
            'pageTitle'    => $technologyModel->name,
            'pageSubtitle' => 'توثيق رسمي',
            'canonicalUrl' => route('docs.show', $technology),
        ]);
    }

    /**
     * جلب بيانات مفهوم أو دالة واحدة عبر Fetch API مع كاش مستقل.
     *
     * @param Concept $concept
     * @return JsonResponse
     */
    public function concept(Concept $concept): JsonResponse
    {
        $cacheKey = "concept.show.{$concept->id}";

        $payload = Cache::remember(
            $cacheKey,
            self::CACHE_TTL,
            function () use ($concept) {
                $rawDescription = $concept->description ?? '';

                // تحويل Markdown وإصلاح &lt;?php أولاً، ثم تنظيف الـ HTML بـ Purifier
                $html = $rawDescription !== ''
                    ? Purifier::clean(Str::markdown(html_entity_decode($rawDescription)))
                    : '';

                return [
                    'id'          => $concept->id,
                    'section_id'  => $concept->section_id,
                    'title'       => $concept->title,
                    'type'        => $concept->type,
                    'syntax'      => $concept->syntax ?? '',
                    'return_type' => $concept->return_type ?? '',
                    'description' => $html,
                ];
            }
        );

        return response()->json($payload);
    }

    /**
     * تنظيف محتوى التقنية والأقسام من أي أكواد HTML ضارة.
     *
     * @param Technology $technology
     * @return void
     */
    private function sanitizeTechnologyContent(Technology $technology): void
    {
        $technology->description = Purifier::clean($technology->description ?? '');

        $technology->sections->each(function ($section) {
            $section->description = Purifier::clean($section->description ?? '');
        });
    }
}