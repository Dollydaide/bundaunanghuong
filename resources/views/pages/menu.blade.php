@extends('layouts.app')
@section('title', 'Thực đơn')

@section('content')
<section class="section page-head">
    <h1 class="serif">Thực đơn</h1>
    <p class="lead">Giá tính theo nghìn đồng (K). Mọi mẹt bún đều rán nóng, pha mắm tôm tại chỗ.</p>
</section>

<section class="section">
    <h2 class="serif title">Món chính</h2>
    <div class="grid two">
        @foreach ($main as $item)
            @include('partials.menu-card', ['item' => $item])
        @endforeach
    </div>
</section>

<section class="section">
    <div class="grid two">
        <article class="glass card reveal">
            <h2 class="serif">Món thêm</h2>
            <ul class="price-list">
                @foreach ($extra as [$n, $p])<li><span>{{ $n }}</span><b>{{ $p }}K</b></li>@endforeach
            </ul>
        </article>
        <article class="glass card reveal">
            <h2 class="serif">Thức uống</h2>
            <ul class="price-list">
                @foreach ($drinks as [$n, $p])<li><span>{{ $n }}</span><b>{{ $p }}K</b></li>@endforeach
            </ul>
        </article>
    </div>
</section>

<section class="section">
    <figure class="glass menu-photo reveal">
        <img src="{{ asset('images/menu.jpg') }}" alt="Thực đơn bún đậu mắm tôm Nàng Hương" loading="lazy">
    </figure>
    <p class="note">Đặt món: <a href="tel:{{ config('nanghuong.phone_raw') }}">{{ config('nanghuong.phone') }}</a> (Zalo). Wi-Fi quán: xincamon.</p>
</section>
@endsection
