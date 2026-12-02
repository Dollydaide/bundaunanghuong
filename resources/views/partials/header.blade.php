@php
    $links = [
        'home' => 'Trang chủ',
        'story' => 'Câu chuyện',
        'menu' => 'Thực đơn',
        'branches' => 'Chi nhánh',
        'contact' => 'Liên hệ',
    ];
@endphp
<header class="site-header">
    <div class="glass nav">
        <a class="brand" href="{{ route('home') }}" aria-label="Nàng Hương – trang chủ">
            <img src="{{ asset('images/logo.jpg') }}" alt="" width="44" height="44">
            <span>Nàng Hương</span>
        </a>
        <button class="nav-toggle" aria-expanded="false" aria-controls="nav-links" aria-label="Mở menu">
            <span></span><span></span><span></span>
        </button>
        <nav id="nav-links" class="nav-links" aria-label="Điều hướng chính">
            @foreach ($links as $route => $label)
                <a href="{{ route($route) }}" @class(['active' => request()->routeIs($route)]) @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a class="btn small" href="tel:{{ config('nanghuong.phone_raw') }}">{{ config('nanghuong.phone') }}</a>
        </nav>
    </div>
</header>
