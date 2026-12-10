<x-app-layout :title="$title">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('تعديل التقنية') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Form Card Container -->
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700/60 transition-all">

                <!-- Card Header with Gradient Accent -->
                <div
                    class="relative px-6 py-6 bg-gradient-to-r from-amber-500/10 via-orange-500/5 to-transparent border-b border-gray-100 dark:border-gray-700/60">
                    <div class="flex items-center space-x-3 rtl:space-x-reverse">
                        <div class="p-2.5 bg-amber-500 text-white rounded-xl shadow-md shadow-amber-500/20">
                            <!-- Edit Icon -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">تعديل: {{ $technology->name }}
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">قم بتحديث المعلومات الخاصة بهذه
                                التقنية.</p>
                        </div>
                    </div>
                </div>

                <!-- Form Body -->
                <form action="{{ route('technology.update', $technology) }}" method="POST"
                    class="p-6 sm:p-8 space-y-6">
                    @csrf

                    <!-- Field: Name -->
                    <div class="space-y-2">
                        <x-input-label for="name" :value="'اسم التقنية'"
                            class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
                        <div class="relative">
                            <x-text-input id="name" name="name" type="text"
                                class="w-full px-4 py-3 rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-900/50 dark:text-gray-100 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all duration-200 shadow-sm"
                                placeholder="مثال: Laravel, React, Vue.js" :value="old('name', $technology->name)" required autofocus
                                dir="auto" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs" />
                    </div>

                    <!-- Field: Description -->
                    <!-- Technology Description (Toast UI Editor) -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">وصف
                            التقنية</label>

                        <div id="markdown-editor"></div>

                        <!-- ⚠️ لاحظ هنا: الـ name والـ id طابقناهم مع اسم الحقل عندك (description) -->
                        <input type="hidden" name="description" id="description-input"
                            value="{{ old('description', $technology->description ?? '') }}">

                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div
                        class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100 dark:border-gray-700/60">
                        <a href="{{ route('technology.index') }}"
                            class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-all duration-200">
                            إلغاء
                        </a>

                        <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold shadow-lg shadow-amber-500/25 hover:shadow-amber-500/35 active:scale-[0.98] transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>تحديث التقنية</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    @pushOnce('scripts')
        @vite('resources/js/text-editor.js')
    @endPushOnce
</x-app-layout>
