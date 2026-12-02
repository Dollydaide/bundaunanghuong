@extends('layouts.app')
@section('title', 'Liên hệ')

@section('content')
<section class="section page-head">
    <h1 class="serif">Liên hệ</h1>
    <p class="lead">Đặt mẹt, hỏi chi nhánh hay mở quán cùng Nàng Hương, cứ gọi cho tụi mình.</p>
</section>
<section class="section">
    <div class="grid two">
        <article class="glass card reveal">
            <h3 class="serif">Gọi đặt món</h3>
            <p class="big"><a href="tel:{{ config('nanghuong.phone_raw') }}">{{ config('nanghuong.phone') }}</a></p>
            <p>Mỗi ngày, giờ mở cửa theo từng chi nhánh.</p>
        </article>
        <article class="glass card reveal">
            <h3 class="serif">Email hợp tác</h3>
            <p class="big">{{ config('nanghuong.email') }}</p>
            <p>Hợp tác nhượng quyền, giao hàng, sự kiện.</p>
        </article>
    </div>
</section>
@endsection
