<?php

namespace Database\Seeders;

use App\Models\Concept;
use App\Models\Section;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DocumentationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. التأكد من وجود تقنية PHP (أو جلبها لو موجودة مسبقاً)
        $php = Technology::firstOrCreate(
            ['slug' => 'php'],
            ['name' => 'PHP'] // عدّل اسم العمود هنا لو كان عندك 'title' بدل 'name'
        );

        // 2. قراءة كل ملفات JSON داخل database/seeders/data/
        $dataDir = database_path('seeders/data');

        if (!File::isDirectory($dataDir)) {
            $this->command->warn("المجلد غير موجود: {$dataDir}");
            return;
        }

        $files = collect(File::files($dataDir))
            ->filter(fn ($file) => $file->getExtension() === 'json');

        if ($files->isEmpty()) {
            $this->command->warn("لا توجد ملفات JSON داخل: {$dataDir}");
            return;
        }

        foreach ($files as $file) {
            $items = json_decode(File::get($file->getPathname()), true);

            if (!is_array($items) || empty($items)) {
                $this->command->warn("تخطي الملف الفارغ أو غير الصالح: {$file->getFilename()}");
                continue;
            }

            $sectionSlug = pathinfo($file->getFilename(), PATHINFO_FILENAME);

            // 3. التأكد من وجود القسم (Section) مربوطاً بـ technology_id الخاص بـ PHP
            $section = Section::firstOrCreate(
                [
                    'technology_id' => $php->id,
                    'slug'          => $sectionSlug,
                ],
                [
                    'title' => Str::headline($sectionSlug),
                ]
            );

            $count = 0;

            // 4. إضافة أو تحديث كل دالة (Concept)
            foreach ($items as $item) {
                $content = trim($item['content'] ?? '');

                // تخطي الدوال الفارغة (مثل alias chop)
                if (empty($item['slug']) || $content === '') {
                    continue;
                }

                Concept::updateOrCreate(
                    [
                        'section_id' => $section->id,
                        'slug'       => $item['slug'],
                    ],
                    [
                        'title'       => $item['title'] ?? $item['slug'],
                        'description' => $content,
                        'type'        => 'function',
                        'syntax'      => $item['syntax'] ?? null,
                        'return_type' => $item['return_type'] ?? null,
                    ]
                );

                $count++;
            }

            $this->command->info("تم استيراد/تحديث {$count} دالة في قسم [{$sectionSlug}].");
        }
    }
}