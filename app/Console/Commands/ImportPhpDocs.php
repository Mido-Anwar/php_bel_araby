<?php


namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class ImportPhpDocs extends Command
{
    // هنا بنعرّف اسم الأمر والـ options
    protected $signature = 'docs:import {section=strings} {--limit=5}';

    protected $description = 'استيراد وترجمة دوال توثيق PHP من DocBook XML عبر Ollama محلياً';

    public function handle(): int
    {
        $section = $this->argument('section');
        $limit = (int) $this->option('limit');

        $sourceDir = getenv('HOME') . "/dev/doc-en/reference/{$section}/functions";

        if (!File::isDirectory($sourceDir)) {
            $this->error("المجلد غير موجود: {$sourceDir}");
            $this->line('تأكد أنك سحبت المستودع بـ: git clone --depth 1 https://github.com/php/doc-en.git ~');
            return self::FAILURE;
        }

        $files = collect(File::files($sourceDir))
            ->filter(fn ($file) => $file->getExtension() === 'xml')
            ->sortBy(fn ($file) => $file->getFilename())
            ->take($limit > 0 ? $limit : null)
            ->values();

        if ($files->isEmpty()) {
            $this->warn('لا توجد ملفات XML في هذا المجلد.');
            return self::SUCCESS;
        }

        $this->info("جاري معالجة {$files->count()} ملف من قسم {$section}...");

        $results = [];

        foreach ($files as $file) {
            $slug = pathinfo($file->getFilename(), PATHINFO_FILENAME);
            $this->line("← جاري قراءة وترجمة: {$slug}");

            $rawXml = File::get($file->getPathname());
            $parsed = $this->parseDocBookXml($rawXml, $slug);

            if (!$parsed) {
                $this->warn("تخطّي {$slug} لعدم القدرة على قراءة الـ XML.");
                continue;
            }

            // ترجمة الشرح فقط مع إبقاء الكود كما هو
            $translatedDesc = $this->translateWithOllama($parsed['purpose'] . "\n\n" . $parsed['description']);

            $content = $translatedDesc;
            if (!empty($parsed['examples'])) {
                $content .= "\n\n### أمثلة برمجية\n\n";
                foreach ($parsed['examples'] as $example) {
                    $content .= "```php\n{$example}\n```\n\n";
                }
            }

            $results[] = [
                'slug' => $slug,
                'title' => $parsed['title'],
                'section' => $section,
                'content' => trim($content),
            ];
        }

        $outputPath = database_path("seeders/data/{$section}.json");
        File::ensureDirectoryExists(dirname($outputPath));
        File::put($outputPath, json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->info("تم الحفظ بنجاح في: {$outputPath}");
        return self::SUCCESS;
    }

    private function parseDocBookXml(string $xml, string $fallbackSlug): ?array
    {
        // معالجة مبدئية لبعض الـ Entities الشائعة في php/doc-en حتى لا يتوقف SimpleXML
        $replacements = [
            '&true;' => 'true',
            '&false;' => 'false',
            '&null;' => 'null',
            '&return.success;' => 'Returns true on success or false on failure.',
            '&php;' => 'PHP',
            '&nbsp;' => ' ',
        ];
        $cleanXml = str_replace(array_keys($replacements), array_values($replacements), $xml);
        // حذف أي Entities متبقية غير معروفة
        $cleanXml = preg_replace('/&[a-zA-Z0-9._-]+;/', '', $cleanXml);

        libxml_use_internal_errors(true);
        $doc = simplexml_load_string($cleanXml);
        libxml_clear_errors();

        if (!$doc) {
            return null;
        }

        $title = trim((string) ($doc->xpath('//*[local-name()="refname"]')[0] ?? $fallbackSlug));
        $purpose = trim(strip_tags((string) ($doc->xpath('//*[local-name()="refpurpose"]')[0] ?? '')));

        $descNodes = $doc->xpath('//*[local-name()="refsect1" and @role="description"]//*[local-name()="para"]');
        $description = collect($descNodes ?: [])
            ->map(fn ($node) => trim(preg_replace('/\s+/', ' ', strip_tags($node->asXML()))))
            ->filter()
            ->implode("\n");

        $exampleNodes = $doc->xpath('//*[local-name()="refsect1" and @role="examples"]//*[local-name()="programlisting"]');
        $examples = collect($exampleNodes ?: [])
            ->map(fn ($node) => trim(html_entity_decode((string) $node)))
            ->filter()
            ->values()
            ->all();

        return [
            'title' => $title,
            'purpose' => $purpose,
            'description' => $description,
            'examples' => $examples,
        ];
    }

    private function translateWithOllama(string $text): string
    {
        $text = trim($text);
        if ($text === '') {
            return '';
        }

        $prompt = <<<PROMPT
أنت مهندس برمجيات خبير ومترجم تقني متخصص في اللغة العربية، تقوم بكتابة التوثيق الرسمي للغة PHP لمنصة "PHP بالعربي".
ترجم النص التالي إلى عربية فصحى تقنية احترافية وسلسة بدون ترجمة حرفية.
القواعد:
- اترك أسماء الدوال، المتغيرات (\$var)، وأنواع البيانات (string, int, array, bool, null) بالإنجليزية داخل علامات backticks (`).
- لا تكتب أي مقدمات أو تعليقات؛ أرجع الترجمة فقط بصيغة Markdown.

النص:
{$text}
PROMPT;

        try {
            $response = Http::timeout(120)->post('http://localhost:11434/api/generate', [
                'model' => 'qwen2.5:3b',
                'prompt' => $prompt,
                'stream' => false,
            ]);

            if ($response->successful()) {
                return trim($response->json('response', $text));
            }
        } catch (\Throwable $e) {
            $this->warn("فشل الاتصال بـ Ollama: {$e->getMessage()}");
        }

        return $text;
    }
}
