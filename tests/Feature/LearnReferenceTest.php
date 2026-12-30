<?php

namespace Tests\Feature;

use App\Models\Concept;
use App\Models\Section;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearnReferenceTest extends TestCase
{
    use RefreshDatabase;

    private function createDocsSample(): array
    {
        $tech = Technology::create([
            'name' => 'PHP',
            'slug' => 'php',
            'is_published' => true,
            'description' => 'لغة برمجة للويب',
        ]);

        $section = Section::create([
            'technology_id' => $tech->id,
            'title' => 'Strings',
            'slug' => 'strings',
            'description' => 'التعامل مع النصوص',
        ]);

        $concept = Concept::create([
            'section_id' => $section->id,
            'title' => 'strlen',
            'slug' => 'strlen',
            'type' => 'function',
            'syntax' => 'strlen(string $string): int',
            'return_type' => 'int',
            'description' => 'تحسب طول النص',
        ]);

        return [$tech, $section, $concept];
    }

    public function test_technology_page_loads_successfully(): void
    {
        [$tech] = $this->createDocsSample();

        $response = $this->get(route('docs.show', $tech->slug));

        $response->assertStatus(200);
        $response->assertSee('PHP');
        $response->assertViewHas('initialConcept', null);
    }

    public function test_concept_seo_page_loads_with_initial_concept(): void
    {
        [$tech, , $concept] = $this->createDocsSample();

        $response = $this->get(route('docs.show', [$tech->slug, $concept->slug]));

        $response->assertStatus(200);
        $response->assertSee('strlen');
        $response->assertViewHas('initialConcept', function ($initial) use ($concept) {
            return is_array($initial) && $initial['id'] === $concept->id;
        });
    }

    public function test_concept_ajax_endpoint_returns_json(): void
    {
        [, , $concept] = $this->createDocsSample();

        $response = $this->getJson(route('docs.concepts.show', $concept->id));

        $response->assertStatus(200);
        $response->assertJson([
            'id' => $concept->id,
            'title' => 'strlen',
            'type' => 'function',
        ]);
    }

    public function test_missing_technology_or_concept_returns_404(): void
    {
        [$tech] = $this->createDocsSample();

        $this->get('/docs/not-exist')->assertStatus(404);
        $this->get("/docs/{$tech->slug}/not-exist")->assertStatus(404);
    }
}