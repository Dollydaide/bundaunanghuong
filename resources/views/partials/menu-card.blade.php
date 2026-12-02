<article class="glass card menu-card reveal">
    @if (!empty($item['hot']))<span class="badge">Đặc biệt</span>@endif
    <h3 class="serif">{{ $item['name'] }}</h3>
    <p>{{ $item['desc'] }}</p>
    <strong class="price">{{ $item['p1'] }}K <small>/ 1 người</small> · {{ $item['p2'] }}K <small>/ 2 người</small></strong>
</article>
