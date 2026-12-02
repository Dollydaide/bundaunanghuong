@extends('layouts.app')
@section('title', 'Trang chủ')

@section('content')
<section class="hero">
    <div class="glass hero-card reveal">
        <img class="hero-logo" src="{{ asset('images/logo.jpg') }}" alt="Logo bún đậu mắm tôm Nàng Hương" width="180" height="180">
        <p class="eyebrow">Bún đậu mắm tôm · {{ config('nanghuong.branch_count') }} chi nhánh</p>
        <h1 class="serif">Vị của mẹ,<br><em>tình của nhà</em></h1>
        <p class="lead">Đậu rán nóng, rau tươi trong ngày, mắm tôm pha theo công thức của mẹ. Một mẹt bún bắt đầu từ Cà Mau, giờ đã đến với bạn.</p>
        <div class="actions">
            <a class="btn" href="{{ route('menu') }}">Xem thực đơn</a>
            <a class="btn ghost" href="{{ route('story') }}">Câu chuyện của Hiếu</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="grid three">
        @foreach ([['Sạch', 'Nguyên liệu chọn kỹ, bếp rửa dọn mỗi ngày.'], ['Tươi', 'Rau mua trong ngày, đậu rán nóng khi khách gọi.'], ['Đúng vị mẹ', 'Mắm tôm pha một công thức, quán nào cũng như quán gốc.']] as [$t, $d])
            <article class="glass card reveal">
                <h3 class="serif">{{ $t }}</h3>
                <p>{{ $d }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="section">
    <div class="glass spotlight reveal">
        <div class="spot-text">
            <span class="badge">Món đặc biệt · Bán chạy nhất</span>
            <h2 class="serif">{{ $featured['name'] }}</h2>
            <p class="lead left">Một mẹt đầy đặn cho trọn bữa: {{ $featured['desc'] }}, kèm rau sống tươi và bát mắm tôm pha theo công thức của mẹ.</p>
            <ul class="chips">
                @foreach (explode(', ', $featured['desc']) as $part)<li>{{ ucfirst($part) }}</li>@endforeach
            </ul>
            <div class="prices">
                <div><small>1 người</small><strong>{{ $featured['p1'] }}K</strong></div>
                <div><small>2 người</small><strong>{{ $featured['p2'] }}K</strong></div>
            </div>
            <a class="btn" href="tel:{{ config('nanghuong.phone_raw') }}">Gọi đặt ngay</a>
        </div>
        <div class="spot-photo">
            <img src="{{ asset('images/menu.jpg') }}" alt="Thực đơn bún đậu Nàng Hương, nổi bật Bún Đậu Đặc Biệt" loading="lazy">
        </div>
    </div>
    <p class="center"><a class="btn ghost" href="{{ route('menu') }}">Xem toàn bộ thực đơn</a></p>
</section>

<section class="section">
    <div class="glass quote reveal">
        <p class="serif">“Mình không bán bún đậu. Mình bán cảm giác được về nhà.”</p>
        <span>— Hiếu, người sáng lập Nàng Hương</span>
    </div>
</section>
@endsection
