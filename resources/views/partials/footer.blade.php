<footer class="site-footer">
    <div class="glass footer-inner">
        <div>
            <strong class="serif">Nàng Hương</strong>
            <p>{{ config('nanghuong.tagline') }}.<br>Từ Cà Mau, một mẹt bún, một lời hứa.</p>
        </div>
        <div>
            <strong>Liên hệ</strong>
            <p><a href="tel:{{ config('nanghuong.phone_raw') }}">{{ config('nanghuong.phone') }}</a><br>{{ config('nanghuong.email') }}</p>
        </div>
        <div>
            <strong>Khám phá</strong>
            <p><a href="{{ route('story') }}">Câu chuyện</a> · <a href="{{ route('menu') }}">Thực đơn</a> · <a href="{{ route('branches') }}">Chi nhánh</a></p>
        </div>
    </div>
    <p class="copy">© {{ date('Y') }} Bún đậu mắm tôm Nàng Hương. Sạch, tươi, đúng vị của mẹ.</p>
</footer>
