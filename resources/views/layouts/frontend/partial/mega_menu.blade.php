<div class="am-mega">
    <ul class="am-mega-list">
        @foreach ($menus['mega_menus'] as $menu)
            @php $subs = $menus['sub_menus'][$menu->id] ?? null; @endphp
            <li>
                <a href="{{ route('category.index', [$menu->category_id, $menu->category_slug, $menu->name]) }}">
                    @include('layouts.frontend.partial.cat_icon', ['name' => $menu->name])
                    <span>{{ $menu->name }}</span>
                    @if($subs && count($subs))<i class="fa-solid fa-chevron-right am-caret"></i>@endif
                </a>

                @if($subs && count($subs))
                <div class="am-mega-sub">
                    <div class="am-mega-grid">
                        @foreach ($subs->take(30) as $item)
                            <a href="{{ route('category.singleCategoryPage', $item->id) }}">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->name }}">
                                <span>{{ $item->name }}</span>
                            </a>
                        @endforeach
                    </div>
                    @if($subs->count() > 30)
                        <a class="am-mega-more" href="{{ route('category.index', [$menu->category_id, $menu->category_slug, $menu->name]) }}">Read More →</a>
                    @endif
                </div>
                @endif
            </li>
        @endforeach
    </ul>
</div>