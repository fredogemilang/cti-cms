{{--
    Admin Sidebar Navigation
    
    All items are rendered generically from AdminMenuBuilder::getUnifiedMenuList().
    To add a new menu item, register it in AdminMenuBuilder — it will automatically
    appear here AND in the Menu Customizer.
    
    @see \App\Services\AdminMenuBuilder
    @see components/admin/sidebar-item.blade.php
--}}

@php
    $sidebarUnifiedList = app(\App\Services\AdminMenuBuilder::class)->getUnifiedMenuList();
    $currentUser = auth()->user();

    $groupedSidebarSections = [];
    foreach (\App\Services\AdminMenuBuilder::SECTIONS as $secName) {
        $groupedSidebarSections[$secName] = [];
    }

    foreach ($sidebarUnifiedList as $item) {
        if (! ($item['is_active'] ?? true)) {
            continue;
        }
        $perm = $item['permission'] ?? null;
        if (! empty($perm) && (! $currentUser || ! $currentUser->can($perm))) {
            continue;
        }
        $sec = \App\Services\AdminMenuBuilder::normalizeSection($item['section'] ?? null, \App\Services\AdminMenuBuilder::SECTION_CONTENT);
        $groupedSidebarSections[$sec][] = $item;
    }
@endphp

<ul class="space-y-1 pb-12">
    @foreach($groupedSidebarSections as $sectionName => $sectionItems)
        @if(!empty($sectionItems))
            <li class="px-4 pt-4 pb-2">
                <span class="text-[10px] font-bold text-[#6F767E] uppercase tracking-widest sidebar-text">{{ $sectionName }}</span>
            </li>

            @foreach($sectionItems as $item)
                <x-admin.sidebar-item :item="$item" />
            @endforeach
        @endif
    @endforeach
</ul>
