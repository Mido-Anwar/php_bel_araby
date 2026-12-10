<x-app-layout :title="$title">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 rounded-xl">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-2xl text-gray-900 dark:text-white leading-tight">
                        إدارة المنشورات والمقالات (Posts)
                    </h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        عرض وتعديل والتحكم في كافة المقالات المنشورة في الموقع
                    </p>
                </div>
            </div>

            <!-- Action Button -->
            <a href="{{ route('post.create') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-md shadow-blue-500/20 active:scale-[0.98] transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>إضافة منشور جديد</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Flash Message -->
        <div class="mt-4 space-y-2">
            <x-message :message="session('success-store-post')" :color="'green'" />
            <x-message :message="session('success-update-post')" :color="'blue'" />
            <x-message :message="session('success-delete-post')" :color="'red'" />
            <x-message :message="session('success-publish-post')" :color="'green'" />
            <x-message :message="session('success-unpublish-post')" :color="'black'" />
        </div>

        <!-- Posts Table Container -->
        <div
            class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700/60 shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm text-gray-600 dark:text-gray-300">
                    <thead
                        class="bg-gray-50/80 dark:bg-gray-900/50 text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider border-b border-gray-100 dark:border-gray-700/60">
                        <tr>
                            <th scope="col" class="px-4 py-4">#</th>
                            <th scope="col" class="px-4 py-4">الصورة</th>
                            <th scope="col" class="px-4 py-4 max-w-xs">العنوان (Title)</th>
                            <th scope="col" class="px-4 py-4">الحالة</th>
                            <th scope="col" class="px-4 py-4">الكاتب (Author)</th>
                            <th scope="col" class="px-4 py-4">اسم السلسلة </th>
                            <th scope="col" class="px-4 py-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/60">
                        @forelse ($posts as $post)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-6 py-4 font-bold text-gray-700 dark:text-gray-400">
                                    {{ $loop->iteration  }}
                                </td>

                                <!-- Column: Post Image -->
                                <td class="px-6 py-4">
                                    <div
                                        class="w-12 h-12 rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700/50 shrink-0">
                                        @if ($post->image)
                                            <img src="{{ asset('storage/' . $post->image->file_path) }}"
                                                alt="{{ $post->image->alt_text }}" loading="lazy"
                                                class="w-full h-auto  object-cover">
                                        @else
                                            {{-- Placeholder SVG مدمج --}}
                                            <div
                                                class="w-full h-full flex items-center justify-center bg-gray-100 dark:bg-gray-900 text-emerald-600 dark:text-emerald-400">
                                                <svg class="w-5 h-5 opacity-80" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 8h16M4 8a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V8z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <!-- Column: Compact Title -->
                                <td class="px-6 py-4 max-w-xs">
                                    <a href="{{ route('post.show', $post) }}"
                                        class="font-bold text-gray-900 dark:text-white truncate">
                                        {{ Str::limit(strip_tags($post->title ?? ''), 20) }}
                                    </a>

                                </td>

                                <!-- Column: Status Badge -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($post->is_published)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            منشور
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            مخفي (مسودة)
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-7 h-7 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center text-xs">
                                            {{ mb_substr($post->user->name ?? 'A', 0, 1) }}
                                        </div>
                                        <span class="font-medium text-gray-800 dark:text-gray-200">
                                            {{ $post->user->name ?? 'غير معروف' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($post->series_slug)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-500/20">
                                            <span>{{ $post->series_slug }}</span>
                                            @if ($post->series_order)
                                                <span class="opacity-60">•</span>
                                                <span class="font-bold">#{{ $post->series_order }}</span>
                                            @endif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-500/10 text-gray-500 dark:text-gray-400 border border-gray-500/20">
                                            بدون سلسلة
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Toggle Publish Link -->
                                        <!-- Toggle Publish / Unpublish Form -->
                                        @can('publish', $post)
                                            @if ($post->is_published)
                                                <!-- Unpublish Form -->
                                                <form action="{{ route('post.unpublish', $post) }}" method="POST"
                                                    class="inline"
                                                    onsubmit="return confirm('هل أنت متأكد من رغبتك في إخفاء هذا المنشور؟');">
                                                    @csrf
                                                    <button type="submit"
                                                        class="p-2 rounded-lg text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/50 transition-colors"
                                                        title="إخفاء المنشور">
                                                        <!-- Eye Off Icon -->
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24M1 1l22 22" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <!-- Publish Form -->
                                                <form action="{{ route('post.publish', $post) }}" method="POST"
                                                    class="inline"
                                                    onsubmit="return confirm('هل أنت متأكد من رغبتك في نشر هذا المنشور؟');">
                                                    @csrf
                                                    <button type="submit"
                                                        class="p-2 rounded-lg text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/50 transition-colors"
                                                        title="نشر المنشور">
                                                        <!-- Eye Icon -->
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                        <!-- Edit & Delete conditions -->
                                        @can('update', $post)
                                            <a href="{{ route('post.edit', $post) }}"
                                                class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-950/50 transition-colors"
                                                title="تعديل">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        @endcan
                                        <!-- Delete -->
                                        @can('delete', $post)
                                            <form action="{{ route('post.destroy', $post) }}" method="POST"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا المنشور؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition-colors"
                                                    title="حذف">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                                    لا توجد منشورات مضافة حتى الآن.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($posts->hasPages())
                <div class="p-4 border-t border-gray-100 dark:border-gray-700/60">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
