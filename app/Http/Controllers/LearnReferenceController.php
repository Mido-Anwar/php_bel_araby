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
     * عرض صفحة التقنية، أو صفحة دالة محددة إذا تم تمرير الـ slug الخاص بها (SEO-friendly).
     */
    public function show(string $technology, ?string $concept = null): View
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

                $this->sanitizeTechnologyContent($tech);

                return $tech;
            }
        );

        // 1. لو المستخدم أو جوجل فتح رابط دالة مباشر (/docs/php/addcslashes)
        $initialConcept = null;
        $title = $technologyModel->name;
        $pageTitle = $technologyModel->name;
        $pageSubtitle = 'توثيق رسمي';
        $canonicalUrl = route('docs.show', $technology);

        if ($concept !== null) {
            // نبحث عن الدالة داخل أقسام نفس التقنية فقط (لأمان الروابط)
            $sectionIds = $technologyModel->sections->pluck('id');

            $conceptModel = Concept::whereIn('section_id', $sectionIds)
                ->where('slug', $concept)
                ->firstOrFail();

            $initialConcept = $this->getConceptPayload($conceptModel);

            // تحديث بيانات الـ SEO عشان جوجل يأرشف كل دالة باسمها ورابطها
            $title = "{$initialConcept['title']} | {$technologyModel->name}";
            $pageTitle = $initialConcept['title'];
            $pageSubtitle = "دالة في {$technologyModel->name}";
            $canonicalUrl = route('docs.show', [$technology, $concept]);
        }

        return view('docs.main', [
            'technology'     => $technologyModel,
            'initialConcept' => $initialConcept,
            'title'          => $title,
            'pageTitle'      => $pageTitle,
            'pageSubtitle'   => $pageSubtitle,
            'canonicalUrl'   => $canonicalUrl,
        ]);
    }

    /**
     * جلب بيانات مفهوم أو دالة واحدة عبر Fetch API مع كاش مستقل.
     */
    public function concept(Concept $concept): JsonResponse
    {
        return response()->json($this->getConceptPayload($concept));
    }

    /**
     * دالة مساعدة مشتركة لجلب بيانات الدالة من الكاش (تمنع تكرار الكود).
     */
    private function getConceptPayload(Concept $concept): array
    {
        $cacheKey = "concept.show.{$concept->id}";

        return Cache::remember(
            $cacheKey,
            self::CACHE_TTL,
            function () use ($concept) {
                $rawDescription = $concept->description ?? '';

                $html = $rawDescription !== ''
                    ? Purifier::clean(Str::markdown(html_entity_decode($rawDescription)))
                    : '';

                return [
                    'id'          => $concept->id,
                    'section_id'  => $concept->section_id,
                    'title'       => $concept->title,
                    'slug'        => $concept->slug,
                    'type'        => $concept->type,
                    'syntax'      => $concept->syntax ?? '',
                    'return_type' => $concept->return_type ?? '',
                    'description' => $html,
                ];
            }
        );
    }

    /**
     * تنظيف محتوى التقنية والأقسام من أي أكواد HTML ضارة.
     */
    private function sanitizeTechnologyContent(Technology $technology): void
    {
        $technology->description = Purifier::clean($technology->description ?? '');

        $technology->sections->each(function ($section) {
            $section->description = Purifier::clean($section->description ?? '');
        });
    }
}