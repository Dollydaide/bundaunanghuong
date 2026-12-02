<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bún đậu mắm tôm Nàng Hương') – Nàng Hương</title>
    <meta name="description" content="@yield('description', 'Bún đậu mắm tôm Nàng Hương: hơn 30 chi nhánh, đậu rán nóng, rau tươi trong ngày, mắm tôm pha theo công thức của mẹ.')">
    <meta name="theme-color" content="#1f5a1d">
    <link rel="icon" href="{{ asset('images/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700&family=Playfair+Display:ital,wght@0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- Bộ lọc SVG tạo hiệu ứng khúc xạ kính lỏng (Chromium); trình duyệt khác tự dùng blur --}}
    <svg width="0" height="0" aria-hidden="true" style="position:absolute">
        <filter id="liquid" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
            <feTurbulence type="fractalNoise" baseFrequency="0.012 0.02" numOctaves="2" seed="7" result="noise"/>
            <feGaussianBlur in="noise" stdDeviation="2" result="soft"/>
            <feDisplacementMap in="SourceGraphic" in2="soft" scale="26" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
    </svg>

    <div class="bg" aria-hidden="true"><span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span></div>

    <a class="skip" href="#main">Bỏ qua điều hướng</a>
    @include('partials.header')

    <main id="main">@yield('content')</main>

    @include('partials.footer')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
