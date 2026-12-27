@foreach($categories as $category)
    @if(strtolower($category->name) === 'more') @continue @endif
    @php($isMagazineMenu = $category->slug === 'magazine')
    @php($menuUrl = $isMagazineMenu ? route('archive') : $category->url)
    @php($menuName = $isMagazineMenu ? 'Magazine Archive' : $category->name)
    <div class="mobile-drawer-item {{ $category->children->isNotEmpty() ? 'has-children' : '' }}">
        <div class="mobile-drawer-item-row">
            <a class="mobile-drawer-link {{ ($isMagazineMenu ? request()->routeIs('archive') : request()->url() === $menuUrl) ? 'active' : '' }}" href="{{ $menuUrl }}">{{ $menuName }}</a>
            @if($category->children->isNotEmpty())
                <button class="mobile-drawer-submenu-toggle" type="button" aria-label="Show {{ $category->name }} submenu" aria-expanded="false"><span aria-hidden="true"></span></button>
            @endif
        </div>
        @if($category->children->isNotEmpty())
            <div class="mobile-drawer-submenu" aria-hidden="true" inert>
                @foreach($category->children as $child)
                    <a class="mobile-drawer-sublink {{ isset($activeParentCategory) && $activeParentCategory->is($category) && request()->url() === $child->url ? 'active' : '' }}" href="{{ $child->url }}">{{ $child->name }}</a>
                @endforeach
            </div>
        @endif
    </div>
@endforeach
