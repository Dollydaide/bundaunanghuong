@extends('layouts.app')
@section('title', 'Câu chuyện')
@section('description', 'Chuyện của Hiếu, chàng trai Cà Mau bỏ học năm ba để xây chuỗi bún đậu Nàng Hương hơn 30 chi nhánh.')

@section('content')
<section class="section page-head">
    <p class="eyebrow">Câu chuyện thương hiệu</p>
    <h1 class="serif">Chuyện của thằng Hiếu ở Cà Mau</h1>
</section>

<section class="section story">
    <article class="glass prose reveal">
        <h2 class="serif">Quyết định năm thứ ba</h2>
        <p>Hiếu quê ở Cà Mau, nhà nghèo. Hồi nhỏ, cậu quen mùi khói bếp và tiếng mẹ gọi khách từ sáng sớm. Mẹ cậu tên Hương. Bà bán bún đậu mắm tôm ở đầu hẻm gần chợ, và quán cũng lấy tên bà: <strong>“Nàng Hương”</strong>.</p>
        <p>Lên thành phố học Kinh tế, cuối tuần Hiếu về quê phụ mẹ rửa rau, rán đậu, xếp mẹt. Khách xếp hàng dài, nhưng mỗi ngày mẹ chỉ bán được chừng 60 mẹt. Bà làm từ 3 giờ sáng tới khuya, lưng còng, tay chai, mà nhà vẫn chưa khá lên.</p>
        <p>Đêm cuối tháng 11 năm ấy, mẹ ngã xuống giữa lúc dọn hàng vì quá mệt. Nằm trên giường bệnh, bà nói nhỏ:</p>
        <blockquote>“Con ráng học cho xong, đừng khổ như mẹ.”</blockquote>
        <p>Hiếu nhìn bàn tay mẹ mà nghẹn lại. Cậu nghĩ: “Học thêm hai năm nữa thì mẹ còn làm khổ được bao nhiêu mùa nữa?”</p>
    </article>

    <article class="glass prose reveal">
        <h2 class="serif">Bỏ học, về làm cho ra làm</h2>
        <p>Đang học năm ba, Hiếu xin nghỉ. Ba mẹ giận. Bà con trong xóm xì xào: “Học tới năm ba rồi bỏ, uổng quá!” Có đêm cậu nằm nhìn trần nhà, tự hỏi mình có dại không.</p>
        <p>Cậu không làm liều. Cậu lấy cuốn sổ ra ghi từng thứ: bao nhiêu ký đậu, mấy muỗng mắm tôm, giờ nào đông, giờ nào vắng. Cậu thử cả trăm lần: đậu rán sao cho giòn lâu, mắm tôm sao cho thơm mà không nặng mùi, bún sao cho trắng mịn. Mấy bài tính giá vốn, quản lý tiền ở trường, nhờ vậy mà dùng được ngay.</p>
        <p>Những tháng đầu cực lắm. Cậu đẩy chiếc xe cũ ra bán. Có hôm mưa cả buổi, đổ bỏ nguyên mẻ đậu. Có tháng cậu ăn mì gói để dành tiền mua nguyên liệu. Nhưng cậu giữ một lời hứa với mẹ:</p>
        <blockquote>“Sạch, tươi, đúng vị của mẹ.”</blockquote>
    </article>

    <article class="glass prose reveal">
        <h2 class="serif">Mẹt bún đổi đời</h2>
        <p>Một trưa nọ, có cô khách ghé ăn, chụp tấm hình mẹt bún đăng lên mạng. Cô viết: “Quán nhỏ xíu, mà ăn xong thấy như mẹ nấu cho.”</p>
        <p>Mấy bữa sau, khách đông gấp ba. Hiếu không vội mừng. Cậu thuê thêm người, viết công thức thành từng bước để ai làm cũng ra đúng vị. Cậu nói với anh em: “Mình không bán bún đậu. Mình bán cảm giác được về nhà.”</p>
        <p>Năm đầu có một quán. Ba năm sau có năm quán. Giờ đây, Nàng Hương đã có <strong>hơn 30 chi nhánh</strong>. Quán nào cũng giữ đúng ba điều: đậu rán nóng, rau tươi trong ngày, mắm tôm pha theo công thức của mẹ.</p>
    </article>

    <article class="glass prose reveal">
        <h2 class="serif">Điều không có trong sách</h2>
        <p>Ngày khai trương quán lớn nhất, Hiếu mời mẹ cắt băng. Bà mặc chiếc áo bà ba giản dị, nói với bà con:</p>
        <blockquote>“Hồi đó tui chỉ mong con học cho xong. Giờ tui hiểu rồi, nó học ở một lớp khác, lớp của cuộc đời.”</blockquote>
        <p>Trong ngăn kéo, Hiếu vẫn giữ tờ đơn xin nghỉ học. Cậu không tiếc, chỉ giữ để nhớ rằng mình đã dám chọn.</p>
        <ul>
            <li><strong>Bỏ học không phải con đường duy nhất.</strong> Quan trọng là có một lý do đủ lớn để dám bắt đầu.</li>
            <li><strong>Làm nhỏ nhưng làm thật.</strong> Chuỗi nào lớn cũng bắt đầu từ một mẹt bún làm cho đàng hoàng.</li>
            <li><strong>Sống tử tế</strong> với mẹ, với khách, với anh em. Có vậy mới đi đường dài.</li>
        </ul>
    </article>
    <p class="center"><a class="btn" href="{{ route('branches') }}">Tìm quán gần bạn</a></p>
</section>
@endsection
