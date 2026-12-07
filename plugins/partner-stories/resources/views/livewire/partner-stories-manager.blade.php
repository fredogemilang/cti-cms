<div x-data="{ activeLang: 'en' }" class="space-y-6">
    @php
        $canEdit = auth()->user()?->isSuperAdmin() || auth()->user()?->hasPermission('partner-stories.edit');
        $activeCount = collect($stories)->where('is_active', true)->count();
    @endphp

    {{-- Top Bar --}}
    <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-[#EFEFEF] dark:border-[#272B30] p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-bold text-[#111827] dark:text-[#FCFCFC]">Partner Success Stories</h1>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        {{ $activeCount }} Published
                    </span>
                </div>
                <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A]">
                    Paste a YouTube video link to pull its HD thumbnail into Media Library. Clicking "Read More" on <code class="font-mono text-[#111827] dark:text-[#FCFCFC]">/partner</code> opens the YouTube video directly.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ url('/partner') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-[#F4F5F6] dark:bg-[#272B30] text-[#111827] dark:text-[#FCFCFC] hover:bg-gray-200 dark:hover:bg-white/10 transition">
                    <span class="material-symbols-outlined text-base">open_in_new</span>
                    <span>View /partner</span>
                </a>
                @if($canEdit)
                    <button type="button" wire:click="startCreate"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">
                        <span class="material-symbols-outlined text-base">add</span>
                        <span>Add YouTube Story</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Add / Edit Form Panel --}}
    @if($showEditor)
        <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-blue-200 dark:border-blue-900/60 p-6 space-y-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-[#EFEFEF] dark:border-[#272B30] pb-4">
                <div>
                    <h2 class="text-base font-bold text-[#111827] dark:text-[#FCFCFC]">
                        {{ $editingId ? 'Edit Partner Story' : 'Add Partner Story from YouTube' }}
                    </h2>
                    <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A] mt-0.5">
                        Enter the YouTube URL first and click "Fetch YouTube" to pull the thumbnail into WebP Media Library.
                    </p>
                </div>

                <div class="inline-flex p-1 rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] self-start">
                    <button type="button" @click="activeLang = 'en'"
                            :class="activeLang === 'en' ? 'bg-white dark:bg-[#272B30] text-[#111827] dark:text-[#FCFCFC] shadow-sm' : 'text-[#6F767E] dark:text-[#9A9A9A]'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition">
                        English (EN)
                    </button>
                    <button type="button" @click="activeLang = 'id'"
                            :class="activeLang === 'id' ? 'bg-white dark:bg-[#272B30] text-[#111827] dark:text-[#FCFCFC] shadow-sm' : 'text-[#6F767E] dark:text-[#9A9A9A]'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition">
                        Indonesia (ID)
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Left: YouTube URL + Thumbnail Preview --}}
                <div class="lg:col-span-5 space-y-4">
                    <div>
                        <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                            YouTube Video Link *
                        </label>
                        <div class="flex gap-2">
                            <input type="url" wire:model.live.debounce.300ms="youtubeUrl"
                                   placeholder="https://youtu.be/Qchbhwq1Tyg"
                                   class="flex-1 h-11 rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border-none text-sm font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 px-3.5">
                            <button type="button" wire:click="pullYoutubeThumbnail" wire:loading.attr="disabled" wire:target="pullYoutubeThumbnail"
                                    class="px-3.5 h-11 rounded-xl text-xs font-bold bg-[#111827] hover:bg-black dark:bg-[#272B30] dark:hover:bg-[#333840] text-white transition shrink-0 inline-flex items-center gap-1.5 disabled:opacity-60">
                                <span class="material-symbols-outlined text-base" wire:loading.remove wire:target="pullYoutubeThumbnail">download</span>
                                <span wire:loading.remove wire:target="pullYoutubeThumbnail">Fetch</span>
                                <span wire:loading wire:target="pullYoutubeThumbnail">Fetching…</span>
                            </button>
                        </div>
                        @error('youtubeUrl') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        @if($fetchedOembedTitle)
                            <p class="mt-1.5 text-[11px] text-emerald-600 dark:text-emerald-400">
                                YouTube Title: {{ $fetchedOembedTitle }}
                            </p>
                        @endif
                    </div>

                    <div class="rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border border-[#EFEFEF] dark:border-[#272B30] overflow-hidden">
                        <div class="aspect-video w-full bg-gray-200 dark:bg-[#141414] flex items-center justify-center relative">
                            @if($previewImageUrl)
                                <img src="{{ $previewImageUrl }}" alt="Thumbnail Preview" class="w-full h-full object-cover">
                            @else
                                <div class="text-center p-4 space-y-1">
                                    <span class="material-symbols-outlined text-3xl text-[#9A9A9A]">smart_display</span>
                                    <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A]">Thumbnail auto-pulled on Fetch / Save</p>
                                </div>
                            @endif
                        </div>
                        <div class="p-3 flex items-center justify-between gap-2 text-xs">
                            <span class="text-[#6F767E] dark:text-[#9A9A9A] truncate">
                                {{ $imagePath ?: 'Will be imported cleanly via MediaService' }}
                            </span>
                            <button type="button" wire:click="openCoverMediaPicker"
                                    class="text-blue-600 dark:text-blue-400 font-semibold hover:underline shrink-0">
                                Custom Image
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                                Bottom Bar Color
                            </label>
                            <select wire:model="accentColor"
                                    class="w-full h-11 rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border-none text-sm font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 px-3">
                                <option value="#ED7F22">Orange (#ED7F22)</option>
                                <option value="#04B1C7">Cyan (#04B1C7)</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                                Visibility
                            </label>
                            <label class="h-11 rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] px-3.5 flex items-center justify-between cursor-pointer">
                                <span class="text-xs font-semibold text-[#111827] dark:text-[#FCFCFC]">Published</span>
                                <input type="checkbox" wire:model="isActive" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Right: Bilingual Copy --}}
                <div class="lg:col-span-7 space-y-4">
                    <div x-show="activeLang === 'en'" class="space-y-4">
                        <div>
                            <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                                Partner Name / Heading (EN) *
                            </label>
                            <input type="text" wire:model="partnerNameEn"
                                   placeholder="e.g. Mr. Wahyudi Chandra – Director of PT Multipolar Technology Tbk"
                                   class="w-full h-11 rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border-none text-sm font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 px-4">
                            @error('partnerNameEn') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                                Story Summary (EN) *
                            </label>
                            <textarea wire:model="summaryEn" rows="5"
                                      class="w-full rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border-none text-sm font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 p-3.5 resize-y"></textarea>
                            @error('summaryEn') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                                Link Button Label (EN) *
                            </label>
                            <input type="text" wire:model="linkTextEn"
                                   class="w-full h-11 rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border-none text-sm font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 px-4">
                            @error('linkTextEn') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div x-show="activeLang === 'id'" x-cloak class="space-y-4">
                        <div>
                            <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                                Partner Name / Heading (ID)
                            </label>
                            <input type="text" wire:model="partnerNameId"
                                   placeholder="Opsional, default mengikuti EN jika kosong"
                                   class="w-full h-11 rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border-none text-sm font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 px-4">
                            @error('partnerNameId') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                                Story Summary (ID)
                            </label>
                            <textarea wire:model="summaryId" rows="5"
                                      placeholder="Opsional, default mengikuti EN jika kosong"
                                      class="w-full rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border-none text-sm font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 p-3.5 resize-y"></textarea>
                            @error('summaryId') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] uppercase tracking-wider mb-1.5 block">
                                Link Button Label (ID) *
                            </label>
                            <input type="text" wire:model="linkTextId"
                                   class="w-full h-11 rounded-xl bg-[#F4F5F6] dark:bg-[#0B0B0B] border-none text-sm font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 px-4">
                            @error('linkTextId') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="cancelEdit"
                                class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-[#F4F5F6] dark:bg-[#272B30] text-[#111827] dark:text-[#FCFCFC] hover:bg-gray-200 dark:hover:bg-white/10 transition">
                            Cancel
                        </button>
                        <button type="button" wire:click="saveStory" wire:loading.attr="disabled" wire:target="saveStory,pullYoutubeThumbnail"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition disabled:opacity-60">
                            <span class="material-symbols-outlined text-base" wire:loading.remove wire:target="saveStory">save</span>
                            <span wire:loading.remove wire:target="saveStory">Save Story</span>
                            <span wire:loading wire:target="saveStory">Saving…</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Stories List --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($stories as $idx => $story)
            @php
                $thumbPath = \Plugins\PartnerStories\Support\PartnerStoriesStore::resolveStoryImage($story);
                $thumbUrl = $thumbPath !== '' ? resolve_block_asset($thumbPath) : null;
                $ytUrl = $story['youtube_url'] ?: (!empty($story['youtube_id']) ? 'https://youtu.be/'.$story['youtube_id'] : '');
            @endphp
            <div class="bg-white dark:bg-[#1A1A1A] rounded-2xl border border-[#EFEFEF] dark:border-[#272B30] overflow-hidden flex flex-col justify-between">
                <div class="p-5 flex gap-4">
                    <div class="w-40 shrink-0">
                        <div class="aspect-video rounded-xl overflow-hidden bg-[#F4F5F6] dark:bg-[#0B0B0B] border border-[#EFEFEF] dark:border-[#272B30] relative">
                            @if($thumbUrl)
                                <img src="{{ $thumbUrl }}" alt="{{ $story['partner_name_en'] }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[#9A9A9A]">
                                    <span class="material-symbols-outlined text-2xl">smart_display</span>
                                </div>
                            @endif
                            <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-black/75 text-white font-mono text-[10px]">
                                {{ $story['youtube_id'] ?: 'no-id' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex-1 min-w-0 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-sm font-bold text-[#111827] dark:text-[#FCFCFC] line-clamp-2">
                                {{ $story['partner_name_en'] }}
                            </h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ ($story['is_active'] ?? true) ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-gray-100 text-gray-600 dark:bg-[#272B30] dark:text-[#9A9A9A]' }}">
                                {{ ($story['is_active'] ?? true) ? 'Published' : 'Hidden' }}
                            </span>
                        </div>

                        <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A] line-clamp-3 leading-relaxed">
                            {{ $story['summary_en'] }}
                        </p>

                        @if($ytUrl)
                            <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:underline break-all">
                                <span class="material-symbols-outlined text-sm">play_circle</span>
                                <span class="truncate max-w-[240px]">{{ $ytUrl }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if($canEdit)
                    <div class="px-5 py-3 bg-[#F9FAFB] dark:bg-[#141414] border-t border-[#EFEFEF] dark:border-[#272B30] flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-1">
                            <button type="button" wire:click="moveUp('{{ $story['id'] }}')" @disabled($idx === 0)
                                    class="p-1.5 rounded-lg text-xs text-[#6F767E] hover:bg-gray-200 dark:hover:bg-[#272B30] disabled:opacity-30 transition" title="Move Up">
                                <span class="material-symbols-outlined text-base">arrow_upward</span>
                            </button>
                            <button type="button" wire:click="moveDown('{{ $story['id'] }}')" @disabled($idx === count($stories) - 1)
                                    class="p-1.5 rounded-lg text-xs text-[#6F767E] hover:bg-gray-200 dark:hover:bg-[#272B30] disabled:opacity-30 transition" title="Move Down">
                                <span class="material-symbols-outlined text-base">arrow_downward</span>
                            </button>
                            <span class="inline-block w-3 h-3 rounded-full ml-1.5 border border-black/10" style="background-color: {{ $story['accent_color'] ?? '#ED7F22' }};"></span>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button type="button" wire:click="refreshStoryThumbnail('{{ $story['id'] }}')"
                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold text-[#111827] dark:text-[#FCFCFC] bg-white dark:bg-[#1A1A1A] border border-gray-200 dark:border-[#272B30] hover:border-blue-500 transition">
                                Re-fetch YT
                            </button>
                            <button type="button" wire:click="toggleActive('{{ $story['id'] }}')"
                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold text-[#111827] dark:text-[#FCFCFC] bg-white dark:bg-[#1A1A1A] border border-gray-200 dark:border-[#272B30] hover:border-blue-500 transition">
                                {{ ($story['is_active'] ?? true) ? 'Hide' : 'Publish' }}
                            </button>
                            <button type="button" wire:click="startEdit('{{ $story['id'] }}')"
                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/40 hover:bg-blue-100 transition">
                                Edit
                            </button>
                            <button type="button" wire:click="deleteStory('{{ $story['id'] }}')"
                                    wire:confirm="Delete this partner story permanently?"
                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40 transition">
                                Delete
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="md:col-span-2 bg-white dark:bg-[#1A1A1A] rounded-2xl border border-[#EFEFEF] dark:border-[#272B30] p-10 text-center space-y-3">
                <span class="material-symbols-outlined text-4xl text-[#9A9A9A]">smart_display</span>
                <p class="text-sm font-bold text-[#111827] dark:text-[#FCFCFC]">No Partner Stories yet</p>
                <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A]">Click "Add YouTube Story" to paste a YouTube video link and auto-import its thumbnail.</p>
            </div>
        @endforelse
    </div>

    @if($showMediaPicker)
        <livewire:admin.media-picker field="partner_story_cover" :show-modal="true" :key="'partner-story-cover-picker'" />
    @endif
</div>
