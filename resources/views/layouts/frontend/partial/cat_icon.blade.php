@php
    $n = \Illuminate\Support\Str::lower($name ?? '');
    $map = [
        ['kw'=>['fashion','cloth'],'i'=>'fa-shirt','c'=>'#7b3fe4'],
        ['kw'=>['electronic','gadget','mobile','computer'],'i'=>'fa-laptop','c'=>'#1e7be0'],
        ['kw'=>['home','kitchen'],'i'=>'fa-house','c'=>'#f08a1c'],
        ['kw'=>['beauty','care','cosmetic'],'i'=>'fa-spa','c'=>'#e0408f'],
        ['kw'=>['sport','outdoor'],'i'=>'fa-futbol','c'=>'#222222'],
        ['kw'=>['book','station'],'i'=>'fa-book-open','c'=>'#1e63c8'],
        ['kw'=>['islam'],'i'=>'fa-mosque','c'=>'#0f7a2c'],
        ['kw'=>['toy','kid','baby'],'i'=>'fa-puzzle-piece','c'=>'#e8892b'],
        ['kw'=>['health','wellness','medic'],'i'=>'fa-heart-pulse','c'=>'#e5282b'],
    ];
    $icon = 'fa-tag'; $color = '#0f7a2c';
    foreach ($map as $m) { if (\Illuminate\Support\Str::contains($n, $m['kw'])) { $icon = $m['i']; $color = $m['c']; break; } }
@endphp
<i class="fa-solid {{ $icon }} am-ico" style="color:{{ $color }}"></i>