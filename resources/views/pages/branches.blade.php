@extends('layouts.app')
@section('title', 'Chi nhánh')

@section('content')
<section class="section page-head">
    <h1 class="serif">Hơn {{ config('nanghuong.branch_count') }} chi nhánh</h1>
    <p class="lead">Từ Cà Mau đi khắp nơi, vẫn một vị bún của mẹ.</p>
</section>
<section class="section">
    <div class="grid three">
        @foreach ($branches as $b)
            <article class="glass card reveal">
                @if ($b['flagship'])<span class="badge">Quán gốc</span>@endif
                <p class="eyebrow">{{ $b['city'] }}</p>
                <h3 class="serif">{{ $b['name'] }}</h3>
                <p>{{ $b['address'] }}</p>
                <p class="hours">Mở cửa: {{ $b['hours'] }}</p>
            </article>
        @endforeach
    </div>
    <p class="note">Danh sách đang hiển thị một số chi nhánh minh họa. Gọi {{ config('nanghuong.phone') }} để biết quán gần bạn nhất.</p>
</section>
@endsection
