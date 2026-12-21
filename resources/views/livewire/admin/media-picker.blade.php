<div>
    @php
        $selectedMediaIds     = $selectedMediaIds ?? [];
        $multiple             = $multiple ?? false;
        $activeTab            = $activeTab ?? 'library';
        $selectedMedia        = $selectedMedia ?? null;
        $selectedMediaId      = $selectedMediaId ?? null;
        $selectedMediaDetails = $selectedMediaDetails ?? null;
        $showTrigger          = $showTrigger ?? true;
        $compact              = $compact ?? false;
        $uploadFile           = $uploadFile ?? null;
        $uploadFiles          = $uploadFiles ?? [];
        $value                = $value ?? null;
        $accept               = $accept ?? 'image/*';
        $label                = $label ?? 'Select Media';
        $showModal            = $showModal ?? false;
        $isTiptap             = $isTiptap ?? false;
        $filterType           = $filterType ?? 'images';
        $detailsSaved         = $detailsSaved ?? false;
    @endphp

    @if($showTrigger)
    {{-- Trigger Button / Preview --}}
    <div class="space-y-3">
        @if($compact)
            {{-- COMPACT MODE (128x128px) --}}
            @if($value && $selectedMedia)
                <div class="relative w-32 h-32 rounded-xl overflow-hidden group bg-gray-100 dark:bg-[#272B30] border border-gray-200 dark:border-gray-700 shadow-sm">
                    <img
                        src="{{ $selectedMedia['webp_url'] ?? $selectedMedia['url'] }}"
                        alt="{{ $selectedMedia['original_filename'] ?? 'Selected media' }}"
                        class="w-full h-full object-cover">

                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <button
                            type="button"
                            wire:click="openModal"
                            class="p-1.5 bg-white/90 dark:bg-black/90 rounded-lg hover:bg-white dark:hover:bg-black transition-colors"
                            title="Change">
                            <span class="material-symbols-outlined text-[#111827] dark:text-[#FCFCFC] text-sm">swap_horiz</span>
                        </button>
                        <button
                            type="button"
                            wire:click="removeMedia"
                            class="p-1.5 bg-white/90 dark:bg-black/90 rounded-lg hover:bg-white dark:hover:bg-black transition-colors"
                            title="Remove">
                            <span class="material-symbols-outlined text-red-600 text-sm">delete</span>
                        </button>
                    </div>
                </div>
                <div class="text-xs text-gray-500 truncate max-w-[200px]">{{ $selectedMedia['original_filename'] }}</div>
            @else
                <button
                    type="button"
                    wire:click="openModal"
                    class="w-32 h-32 bg-gray-50 dark:bg-[#0B0B0B] rounded-xl border-2 border-dashed border-gray-200 dark:border-[#272B30] flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-gray-100 dark:hover:bg-[#272B30]/50 hover:border-blue-300 dark:hover:border-blue-700 transition-all group">
                    <div class="w-10 h-10 rounded-full bg-white dark:bg-[#272B30] flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-xl text-blue-600">add</span>
                    </div>
                    <span class="text-[10px] font-bold text-[#6F767E] uppercase tracking-wider text-center px-2">{{ $label }}</span>
                </button>
            @endif
        @else
            {{-- DEFAULT MODE (Large / Featured Image) --}}
            @if($value && $selectedMedia)
                <div class="relative aspect-video w-full rounded-xl overflow-hidden group bg-gray-100 dark:bg-[#272B30] border border-gray-200 dark:border-gray-700 shadow-sm">
                    <img
                        src="{{ $selectedMedia['webp_url'] ?? $selectedMedia['url'] }}"
                        alt="{{ $selectedMedia['original_filename'] ?? 'Selected media' }}"
                        class="w-full h-full object-cover">

                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                        <button
                            type="button"
                            wire:click="openModal"
                            class="p-2 bg-white/90 dark:bg-black/90 rounded-lg hover:bg-white dark:hover:bg-black transition-colors"
                            title="Change">
                            <span class="material-symbols-outlined text-[#111827] dark:text-[#FCFCFC]">swap_horiz</span>
                        </button>
                        <button
                            type="button"
                            wire:click="removeMedia"
                            class="p-2 bg-white/90 dark:bg-black/90 rounded-lg hover:bg-white dark:hover:bg-black transition-colors"
                            title="Remove">
                            <span class="material-symbols-outlined text-red-600">delete</span>
                        </button>
                    </div>
                </div>
            @else
                <button
                    type="button"
                    wire:click="openModal"
                    class="w-full aspect-video bg-gray-50 dark:bg-[#0B0B0B] rounded-xl border-2 border-dashed border-gray-200 dark:border-[#272B30] flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-gray-100 dark:hover:bg-[#272B30]/50 hover:border-blue-300 dark:hover:border-blue-700 transition-all group">
                    <div class="w-12 h-12 rounded-full bg-white dark:bg-[#272B30] flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-2xl text-gray-400 group-hover:text-blue-500 transition-colors">add_photo_alternate</span>
                    </div>
                    <span class="text-xs font-bold text-[#6F767E] uppercase tracking-wider">{{ $label }}</span>
                </button>
            @endif
        @endif
    </div>
    @endif

    {{-- WordPress-Style Full-Viewport Media Modal --}}
    @if($showModal)
    <template x-teleport="body">
    <div
        x-data="{
            show: true,
            isDraggingOverModal: false,
            dragDepth: 0,
            handleDragEnter(e) {
                if (e.dataTransfer && Array.from(e.dataTransfer.types || []).includes('Files')) {
                    this.dragDepth++;
                    this.isDraggingOverModal = true;
                }
            },
            handleDragLeave(e) {
                this.dragDepth = Math.max(0, this.dragDepth - 1);
                if (this.dragDepth === 0) {
                    this.isDraggingOverModal = false;
                }
            },
            handleFileDrop(e) {
                this.dragDepth = 0;
                this.isDraggingOverModal = false;
                const files = e.dataTransfer?.files;
                if (files && files.length > 0 && $refs.pickerFileInput) {
                    const dt = new DataTransfer();
                    for (let i = 0; i < files.length; i++) {
                        dt.items.add(files[i]);
                    }
                    $refs.pickerFileInput.files = dt.files;
                    $refs.pickerFileInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        }"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-3 sm:p-5 lg:p-6"
        @keydown.escape.window="$wire.closeModal()">

        {{-- Modal Frame (WordPress 96vw x 90vh proportions) --}}
        <div
            @dragenter.prevent="handleDragEnter($event)"
            @dragover.prevent
            @dragleave.prevent="handleDragLeave($event)"
            @drop.prevent="handleFileDrop($event)"
            x-show="show"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-[0.98]"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-[0.98]"
            class="relative bg-white dark:bg-[#1A1A1A] rounded-2xl w-[96vw] max-w-[1440px] h-[90vh] max-h-[90vh] flex flex-col shadow-2xl border border-gray-200/80 dark:border-[#272B30] overflow-hidden"
            @click.away="$wire.closeModal()">

            {{-- Global File Input (shared across instant modal drop & Upload Files tab) --}}
            <input
                x-ref="pickerFileInput"
                id="wp-media-picker-file-input-{{ $this->getId() }}"
                type="file"
                wire:model="uploadFiles"
                multiple
                accept="{{ $accept }}"
                class="hidden">

            {{-- Modal-Wide Drag-to-Upload Overlay (just like WordPress) --}}
            @can('media.upload')
            <div
                x-show="isDraggingOverModal"
                x-cloak
                class="absolute inset-0 z-40 bg-blue-600/90 backdrop-blur-xs flex flex-col items-center justify-center text-white p-8 pointer-events-none">
                <div class="w-full h-full rounded-2xl border-2 border-dashed border-white/70 flex flex-col items-center justify-center gap-3">
                    <span class="material-symbols-outlined text-6xl">cloud_upload</span>
                    <p class="text-xl font-bold">Drop files anywhere to upload</p>
                    <p class="text-sm text-blue-100">Files upload automatically and appear selected in your Media Library</p>
                </div>
            </div>
            @endcan

            {{-- Header + WordPress Tabs --}}
            <div class="shrink-0 px-6 pt-4 pb-0 border-b border-gray-200 dark:border-[#272B30] flex items-center justify-between gap-4 bg-white dark:bg-[#1A1A1A]">
                <div class="flex flex-col sm:flex-row sm:items-end gap-3 sm:gap-7">
                    <h3 class="text-lg font-bold text-[#111827] dark:text-[#FCFCFC] pb-3.5">{{ $label }}</h3>

                    <div class="flex items-center gap-1 -mb-px">
                        @can('media.upload')
                        <button
                            type="button"
                            wire:click="$set('activeTab', 'upload')"
                            class="px-4 py-2.5 text-xs font-bold border-b-2 transition-colors {{ $activeTab === 'upload' ? 'border-blue-600 text-blue-600 dark:text-blue-400 bg-blue-50/50 dark:bg-blue-950/20 rounded-t-lg' : 'border-transparent text-[#6F767E] hover:text-[#111827] dark:hover:text-[#FCFCFC]' }}">
                            Upload Files
                        </button>
                        @endcan
                        <button
                            type="button"
                            wire:click="$set('activeTab', 'library')"
                            class="px-4 py-2.5 text-xs font-bold border-b-2 transition-colors {{ $activeTab === 'library' ? 'border-blue-600 text-blue-600 dark:text-blue-400 bg-blue-50/50 dark:bg-blue-950/20 rounded-t-lg' : 'border-transparent text-[#6F767E] hover:text-[#111827] dark:hover:text-[#FCFCFC]' }}">
                            Media Library
                        </button>
                    </div>
                </div>

                <button
                    type="button"
                    wire:click="closeModal"
                    class="p-2 mb-2 hover:bg-gray-100 dark:hover:bg-[#272B30] rounded-lg transition-colors"
                    title="Close">
                    <span class="material-symbols-outlined text-[#6F767E] text-xl">close</span>
                </button>
            </div>

            {{-- Instant Upload Progress & Feedback Banner --}}
            <div wire:loading wire:target="uploadFiles, uploadFile, uploadAndSelect"
                 class="shrink-0 mx-6 mt-3 px-4 py-2.5 rounded-xl bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800 flex items-center gap-3">
                <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 animate-spin text-lg">progress_activity</span>
                <span class="text-xs font-semibold text-blue-800 dark:text-blue-200">Uploading &amp; optimizing media into Library…</span>
            </div>

            @if(session()->has('picker-success'))
                <div class="shrink-0 mx-6 mt-3 px-4 py-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold text-emerald-800 dark:text-emerald-200">{{ session('picker-success') }}</p>
                </div>
            @endif
            @if(session()->has('picker-error') || $errors->has('uploadFiles.*'))
                <div class="shrink-0 mx-6 mt-3 px-4 py-2.5 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800">
                    <p class="text-xs font-semibold text-red-800 dark:text-red-200">
                        {{ session('picker-error') ?? $errors->first('uploadFiles.*') }}
                    </p>
                </div>
            @endif

            {{-- Body Area --}}
            <div class="flex-1 flex flex-col lg:flex-row min-h-0 overflow-hidden">
                @if($activeTab === 'library')
                    {{-- LEFT/CENTER: Toolbar + Scrollable Grid + Pinned Pagination Bar --}}
                    <div class="flex-1 flex flex-col min-w-0 min-h-0">
                        {{-- Filter / Search Bar (Fixed) --}}
                        <div class="shrink-0 px-5 py-3 border-b border-gray-100 dark:border-[#272B30] flex flex-wrap items-center gap-3 bg-white dark:bg-[#1A1A1A]">
                            <div class="flex-1 min-w-[200px] relative group">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#6F767E] group-focus-within:text-blue-600 transition-colors text-lg">search</span>
                                <input
                                    type="text"
                                    wire:model.live.debounce.300ms="search"
                                    placeholder="Search media by filename, title, or alt text..."
                                    class="w-full h-9 pl-10 pr-4 rounded-xl border-none bg-[#F4F5F6] dark:bg-[#0B0B0B] text-xs font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 transition-all placeholder:text-[#6F767E]">
                            </div>

                            @if(!$isTiptap)
                                <select
                                    wire:model.live="filterType"
                                    class="h-9 px-3.5 rounded-xl border border-gray-200 dark:border-[#272B30] bg-white dark:bg-[#0B0B0B] text-xs font-semibold text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="all">All Media Types</option>
                                    <option value="images">Images Only</option>
                                    <option value="documents">Documents Only</option>
                                </select>
                            @endif

                            @if($multiple)
                                <button
                                    type="button"
                                    wire:click="toggleSelectAll"
                                    class="h-9 px-3 rounded-xl border border-gray-200 dark:border-[#272B30] text-xs font-bold text-[#6F767E] hover:text-blue-600 hover:border-blue-500 transition-all flex items-center gap-1.5 shrink-0">
                                    <span class="material-symbols-outlined text-sm">select_all</span>
                                    <span>Select Page</span>
                                </button>
                            @endif

                            @can('media.upload')
                                <label
                                    for="wp-media-picker-file-input-{{ $this->getId() }}"
                                    class="h-9 px-3.5 rounded-xl bg-[#F4F5F6] dark:bg-[#272B30] hover:bg-blue-50 dark:hover:bg-blue-950/30 text-xs font-bold text-[#111827] dark:text-[#FCFCFC] hover:text-blue-600 cursor-pointer transition-all inline-flex items-center gap-1.5 shrink-0">
                                    <span class="material-symbols-outlined text-sm">upload</span>
                                    <span>Upload</span>
                                </label>
                            @endcan
                        </div>

                        {{-- Scrollable Grid --}}
                        <div class="flex-1 overflow-y-auto p-4 sm:p-5 min-h-0">
                            @if($mediaItems->count() > 0)
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 xl:grid-cols-6 gap-3">
                                    @foreach($mediaItems as $item)
                                        @php
                                            $isSelected = in_array($item->id, $selectedMediaIds, true) || ($selectedMediaId === $item->id);
                                            $isSvgItem = strtolower((string) $item->file_extension) === 'svg' || str_contains(strtolower((string) $item->mime_type), 'svg');
                                        @endphp
                                        <div
                                            wire:key="media-picker-item-{{ $item->id }}"
                                            wire:click="selectMedia({{ $item->id }})"
                                            class="group relative aspect-square rounded-xl overflow-hidden border-2 cursor-pointer transition-all bg-[#F4F5F6] dark:bg-[#0B0B0B] {{ $isSelected ? 'border-blue-600 ring-2 ring-blue-500/30 shadow-sm' : 'border-gray-200 dark:border-[#272B30] hover:border-blue-400 dark:hover:border-blue-700' }}">
                                            @if($item->isImage())
                                                <img
                                                    src="{{ $item->webp_url ?? $item->url }}"
                                                    alt="{{ $item->alt_text ?? $item->original_filename }}"
                                                    loading="lazy"
                                                    class="w-full h-full {{ $isSvgItem ? 'object-contain p-2.5' : 'object-cover' }}">
                                            @else
                                                <div class="w-full h-full flex flex-col items-center justify-center p-2 text-center gap-1">
                                                    <span class="material-symbols-outlined text-3xl text-[#6F767E]">description</span>
                                                    <span class="text-[10px] font-mono uppercase text-[#6F767E]">{{ $item->file_extension ?: 'file' }}</span>
                                                </div>
                                            @endif

                                            {{-- Filename Hover Pill --}}
                                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/45 to-transparent px-2 py-1.5 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                                <p class="text-[10px] font-medium text-white truncate">{{ $item->original_filename }}</p>
                                            </div>

                                            {{-- WordPress Corner Checkmark --}}
                                            @if($isSelected)
                                                <div class="absolute top-1.5 right-1.5 w-6 h-6 bg-blue-600 text-white rounded-md flex items-center justify-center shadow-md z-10 ring-2 ring-white dark:ring-[#1A1A1A]">
                                                    <span class="material-symbols-outlined text-sm font-bold">check</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center h-full text-center py-12">
                                    <span class="material-symbols-outlined text-5xl text-gray-300 dark:text-[#272B30] mb-3">perm_media</span>
                                    <p class="text-sm font-semibold text-[#111827] dark:text-[#FCFCFC]">No media found</p>
                                    <p class="text-xs text-[#6F767E] mt-1">Try adjusting your search or upload new files.</p>
                                    @can('media.upload')
                                        <button
                                            type="button"
                                            wire:click="$set('activeTab', 'upload')"
                                            class="mt-4 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-xs font-bold text-white transition">
                                            Upload New Media
                                        </button>
                                    @endcan
                                </div>
                            @endif
                        </div>

                        {{-- PINNED PAGINATION BAR (Always visible without scrolling!) --}}
                        <div class="shrink-0 px-5 py-2.5 border-t border-gray-200 dark:border-[#272B30] bg-gray-50/90 dark:bg-[#141414] flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A]">
                                @if($mediaItems->total() > 0)
                                    Showing <span class="font-semibold text-[#111827] dark:text-[#FCFCFC]">{{ $mediaItems->firstItem() }}–{{ $mediaItems->lastItem() }}</span>
                                    of <span class="font-semibold text-[#111827] dark:text-[#FCFCFC]">{{ $mediaItems->total() }}</span> items
                                @else
                                    0 items
                                @endif
                            </p>

                            @if($mediaItems->hasPages())
                                @php
                                    $current = $mediaItems->currentPage();
                                    $last = $mediaItems->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp
                                <div class="flex items-center gap-1">
                                    <button
                                        type="button"
                                        wire:click="previousPage"
                                        @disabled($mediaItems->onFirstPage())
                                        class="h-7 px-2 rounded-lg text-xs font-semibold border border-gray-200 dark:border-[#272B30] bg-white dark:bg-[#1A1A1A] text-[#111827] dark:text-[#FCFCFC] hover:border-blue-500 disabled:opacity-40 disabled:cursor-not-allowed transition flex items-center">
                                        <span class="material-symbols-outlined text-sm">chevron_left</span>
                                    </button>

                                    @if($start > 1)
                                        <button type="button" wire:click="gotoPage(1)"
                                                class="h-7 min-w-[28px] px-2 rounded-lg text-xs font-semibold border border-gray-200 dark:border-[#272B30] bg-white dark:bg-[#1A1A1A] text-[#111827] dark:text-[#FCFCFC] hover:border-blue-500 transition">
                                            1
                                        </button>
                                        @if($start > 2)
                                            <span class="px-1 text-xs text-[#6F767E]">…</span>
                                        @endif
                                    @endif

                                    @for($p = $start; $p <= $end; $p++)
                                        <button
                                            type="button"
                                            wire:click="gotoPage({{ $p }})"
                                            class="h-7 min-w-[28px] px-2 rounded-lg text-xs font-bold border transition {{ $p === $current ? 'bg-blue-600 border-blue-600 text-white' : 'border-gray-200 dark:border-[#272B30] bg-white dark:bg-[#1A1A1A] text-[#111827] dark:text-[#FCFCFC] hover:border-blue-500' }}">
                                            {{ $p }}
                                        </button>
                                    @endfor

                                    @if($end < $last)
                                        @if($end < $last - 1)
                                            <span class="px-1 text-xs text-[#6F767E]">…</span>
                                        @endif
                                        <button type="button" wire:click="gotoPage({{ $last }})"
                                                class="h-7 min-w-[28px] px-2 rounded-lg text-xs font-semibold border border-gray-200 dark:border-[#272B30] bg-white dark:bg-[#1A1A1A] text-[#111827] dark:text-[#FCFCFC] hover:border-blue-500 transition">
                                            {{ $last }}
                                        </button>
                                    @endif

                                    <button
                                        type="button"
                                        wire:click="nextPage"
                                        @disabled(!$mediaItems->hasMorePages())
                                        class="h-7 px-2 rounded-lg text-xs font-semibold border border-gray-200 dark:border-[#272B30] bg-white dark:bg-[#1A1A1A] text-[#111827] dark:text-[#FCFCFC] hover:border-blue-500 disabled:opacity-40 disabled:cursor-not-allowed transition flex items-center">
                                        <span class="material-symbols-outlined text-sm">chevron_right</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- RIGHT SIDEBAR: WordPress Attachment Details Inspector --}}
                    <aside class="w-full lg:w-[320px] xl:w-[350px] shrink-0 border-t lg:border-t-0 lg:border-l border-gray-200 dark:border-[#272B30] bg-[#F8FAFC] dark:bg-[#141414] overflow-y-auto p-5 max-h-[34vh] lg:max-h-none">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#6F767E] dark:text-[#9A9A9A]">
                                Attachment Details
                            </h4>
                            @if($detailsSaved)
                                <span class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400">Saved ✓</span>
                            @endif
                        </div>

                        @if($selectedMediaDetails)
                            <div class="space-y-4">
                                {{-- Preview Thumbnail + File Facts --}}
                                <div class="rounded-xl bg-white dark:bg-[#1A1A1A] border border-gray-200 dark:border-[#272B30] p-3 space-y-3">
                                    <div class="aspect-video w-full rounded-lg overflow-hidden bg-gray-100 dark:bg-[#0B0B0B] flex items-center justify-center">
                                        @if(!empty($selectedMediaDetails['is_image']))
                                            <img
                                                src="{{ $selectedMediaDetails['webp_url'] ?? $selectedMediaDetails['url'] }}"
                                                alt="{{ $selectedMediaDetails['original_filename'] }}"
                                                class="max-w-full max-h-full object-contain">
                                        @else
                                            <span class="material-symbols-outlined text-5xl text-[#6F767E]">description</span>
                                        @endif
                                    </div>

                                    <div class="space-y-1 text-xs">
                                        <p class="font-bold text-[#111827] dark:text-[#FCFCFC] break-all">
                                            {{ $selectedMediaDetails['original_filename'] }}
                                        </p>
                                        <p class="text-[#6F767E] dark:text-[#9A9A9A]">
                                            {{ $selectedMediaDetails['uploaded_at'] }}
                                            @if(!empty($selectedMediaDetails['human_readable_size']))
                                                &bull; {{ $selectedMediaDetails['human_readable_size'] }}
                                            @endif
                                        </p>
                                        @if(!empty($selectedMediaDetails['width']) && !empty($selectedMediaDetails['height']))
                                            <p class="text-[#6F767E] dark:text-[#9A9A9A]">
                                                {{ $selectedMediaDetails['width'] }} &times; {{ $selectedMediaDetails['height'] }} px
                                                @if(!empty($selectedMediaDetails['webp_url']))
                                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-[10px] font-bold">WebP</span>
                                                @endif
                                            </p>
                                        @endif

                                        @can('media.delete')
                                            <div class="pt-1">
                                                <button
                                                    type="button"
                                                    wire:click="deleteSelectedMedia"
                                                    wire:confirm="Delete this media file permanently?"
                                                    class="text-[11px] font-semibold text-red-600 dark:text-red-400 hover:underline">
                                                    Delete permanently
                                                </button>
                                            </div>
                                        @endcan
                                    </div>
                                </div>

                                {{-- Editable Metadata (Alt Text, Title, Description) --}}
                                @php $canEditMedia = auth()->user()?->can('media.edit'); @endphp
                                <div class="space-y-3">
                                    <div>
                                        <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] block mb-1">Alt Text</label>
                                        <input
                                            type="text"
                                            wire:model="detailAltText"
                                            wire:change="saveSelectedDetails"
                                            @disabled(!$canEditMedia)
                                            placeholder="Describe image for accessibility & SEO..."
                                            class="w-full h-9 px-3 rounded-lg bg-white dark:bg-[#0B0B0B] border border-gray-200 dark:border-[#272B30] text-xs font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:opacity-60">
                                    </div>

                                    <div>
                                        <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] block mb-1">Title</label>
                                        <input
                                            type="text"
                                            wire:model="detailTitle"
                                            wire:change="saveSelectedDetails"
                                            @disabled(!$canEditMedia)
                                            class="w-full h-9 px-3 rounded-lg bg-white dark:bg-[#0B0B0B] border border-gray-200 dark:border-[#272B30] text-xs font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:opacity-60">
                                    </div>

                                    <div>
                                        <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] block mb-1">Description</label>
                                        <textarea
                                            wire:model="detailDescription"
                                            wire:change="saveSelectedDetails"
                                            @disabled(!$canEditMedia)
                                            rows="2"
                                            class="w-full p-2.5 rounded-lg bg-white dark:bg-[#0B0B0B] border border-gray-200 dark:border-[#272B30] text-xs font-medium text-[#111827] dark:text-[#FCFCFC] focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-y disabled:opacity-60"></textarea>
                                    </div>

                                    @if($canEditMedia)
                                        <div class="flex justify-end">
                                            <button
                                                type="button"
                                                wire:click="saveSelectedDetails"
                                                wire:loading.attr="disabled"
                                                wire:target="saveSelectedDetails"
                                                class="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-white dark:bg-[#1A1A1A] border border-gray-200 dark:border-[#272B30] text-[#111827] dark:text-[#FCFCFC] hover:border-blue-500 transition">
                                                <span wire:loading.remove wire:target="saveSelectedDetails">Save Details</span>
                                                <span wire:loading wire:target="saveSelectedDetails">Saving…</span>
                                            </button>
                                        </div>
                                    @endif

                                    {{-- File URL + 1-Click Copy --}}
                                    @php $displayUrl = url($selectedMediaDetails['webp_url'] ?? $selectedMediaDetails['url']); @endphp
                                    <div x-data="{ copied: false }">
                                        <label class="text-[11px] font-bold text-[#6F767E] dark:text-[#9A9A9A] block mb-1">File URL</label>
                                        <div class="flex gap-1.5">
                                            <input
                                                type="text"
                                                readonly
                                                value="{{ $displayUrl }}"
                                                @click="$el.select()"
                                                class="flex-1 h-8 px-2.5 rounded-lg bg-gray-100 dark:bg-[#0B0B0B] border border-gray-200 dark:border-[#272B30] text-[11px] font-mono text-[#6F767E] dark:text-[#9A9A9A]">
                                            <button
                                                type="button"
                                                @click="navigator.clipboard?.writeText('{{ $displayUrl }}'); copied = true; setTimeout(() => copied = false, 1800)"
                                                class="px-2.5 h-8 rounded-lg bg-white dark:bg-[#1A1A1A] border border-gray-200 dark:border-[#272B30] text-[11px] font-semibold text-[#111827] dark:text-[#FCFCFC] hover:border-blue-500 transition shrink-0">
                                                <span x-show="!copied">Copy</span>
                                                <span x-show="copied" x-cloak class="text-emerald-600">Copied</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="h-48 lg:h-full min-h-[180px] flex flex-col items-center justify-center text-center px-4 text-[#6F767E] dark:text-[#9A9A9A]">
                                <span class="material-symbols-outlined text-4xl opacity-40 mb-2">info</span>
                                <p class="text-xs font-medium">Click any item on the left to preview and edit its attachment details.</p>
                            </div>
                        @endif
                    </aside>
                @else
                    {{-- WordPress Instant Upload Dropzone --}}
                    <div class="flex-1 p-6 sm:p-10 flex flex-col items-center justify-center min-h-0">
                        <div class="w-full h-full border-2 border-dashed border-gray-300 dark:border-[#272B30] rounded-2xl flex flex-col items-center justify-center text-center p-8 bg-gray-50/60 dark:bg-[#141414]">
                            <div class="w-16 h-16 rounded-full bg-white dark:bg-[#272B30] flex items-center justify-center shadow-sm mb-4">
                                <span class="material-symbols-outlined text-3xl text-blue-600 dark:text-blue-400">cloud_upload</span>
                            </div>
                            <h4 class="text-lg font-bold text-[#111827] dark:text-[#FCFCFC]">
                                Drop files to upload
                            </h4>
                            <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A] my-2">or</p>
                            <label
                                for="wp-media-picker-file-input-{{ $this->getId() }}"
                                class="cursor-pointer px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all inline-flex items-center gap-2">
                                <span class="material-symbols-outlined text-base">add_photo_alternate</span>
                                <span>Select Files</span>
                            </label>
                            <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A] mt-4">
                                Maximum upload file size: {{ round((int) config('media.max_file_size', 10240) / 1024, 1) }} MB.
                                Files upload immediately and open selected in your Library.
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Bottom Footer --}}
            <div class="shrink-0 px-6 py-3.5 border-t border-gray-200 dark:border-[#272B30] bg-white dark:bg-[#1A1A1A] flex items-center justify-between gap-4">
                <div class="min-w-0">
                    @if($multiple)
                        <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A]">
                            Selected: <span class="font-bold text-blue-600 dark:text-blue-400">{{ count($selectedMediaIds) }} item(s)</span>
                        </p>
                    @elseif($selectedMediaDetails)
                        <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A] truncate">
                            Selected: <span class="font-semibold text-[#111827] dark:text-[#FCFCFC]">{{ $selectedMediaDetails['original_filename'] }}</span>
                        </p>
                    @elseif($selectedMedia)
                        <p class="text-xs text-[#6F767E] dark:text-[#9A9A9A] truncate">
                            Selected: <span class="font-semibold text-[#111827] dark:text-[#FCFCFC]">{{ $selectedMedia['original_filename'] ?? '' }}</span>
                        </p>
                    @endif
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <button
                        type="button"
                        wire:click="closeModal"
                        class="px-5 py-2 rounded-xl border border-gray-200 dark:border-[#272B30] text-xs font-semibold text-[#111827] dark:text-[#FCFCFC] hover:bg-gray-50 dark:hover:bg-[#272B30] transition-all">
                        Cancel
                    </button>

                    <button
                        type="button"
                        wire:click="confirmSelection"
                        @if(($multiple && empty($selectedMediaIds)) || (!$multiple && !$selectedMediaId)) disabled @endif
                        class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition-all disabled:opacity-40 disabled:cursor-not-allowed">
                        @if($multiple)
                            Insert Selected ({{ count($selectedMediaIds) }})
                        @else
                            {{ str_starts_with($label, 'Insert') ? $label : 'Select Media' }}
                        @endif
                    </button>
                </div>
            </div>
        </div>
    </div>
    </template>
    @endif
</div>
