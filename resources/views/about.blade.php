@extends('layouts.app')

@section('content')
@php
    $title = 'Về chúng tôi - Công ty An Biên';
    
    // Lấy file mới nhất trong chuyên mục "Hồ sơ năng lực"
    $latestProfile = \App\Models\Document::where('category', 'ho-so-nang-luc')->latest()->first();
    $profileUrl = $latestProfile ? route('documents.show', $latestProfile->id) : url('/thu-vien/ho-so-nang-luc');
@endphp

<section class="relative w-full h-[40vh] min-h-[300px] bg-[#003366] overflow-hidden">
    <img src="{{ asset('images/banner.jpg') }}" alt="Về Công ty An Biên" class="absolute inset-0 w-full h-full object-cover opacity-40">
    <div class="absolute inset-0 bg-gradient-to-t from-[#003366] to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 h-full flex flex-col justify-end pb-12">
        <p class="text-[#E27121] font-bold tracking-[0.3em] uppercase mb-2">Hồ Sơ Năng Lực</p>
        <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-wide">Về Chúng Tôi</h1>
    </div>
</section>

<section class="py-16 md:py-24 bg-white font-['Be_Vietnam_Pro']">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            <!-- Cột trái: Thông tin chi tiết -->
            <div class="lg:col-span-7 space-y-8">
                <div>
                    <h4 class="text-[#0088cc] font-bold uppercase tracking-[0.2em] text-sm mb-3">Về chúng tôi</h4>
                    <h2 class="text-[#1e293b] text-3xl md:text-4xl font-black uppercase leading-tight mb-6">
                        CÔNG TY CỔ PHẦN KHẢO SÁT VÀ KIỂM ĐỊNH CÔNG TRÌNH AN BIÊN
                    </h2>
                    
                    <div class="space-y-6 text-gray-600 text-justify leading-relaxed">
                        <p>
                            <strong>Công ty Cổ phần Khảo sát và Kiểm định Công trình An Biên</strong> là đơn vị tư vấn và thí nghiệm chuyên ngành xây dựng uy tín, được thành lập với sứ mệnh mang đến các giải pháp kiểm định kỹ thuật chính xác và tin cậy nhất.
                        </p>
                        <p>
                            Công ty có trụ sở chính tại <strong>Tổ dân phố 27, Phường An Biên, Thành phố Hải Phòng, Việt Nam</strong>. Với vốn điều lệ <strong>3.000.000.000 VNĐ</strong> (Ba tỷ đồng chẵn), chúng tôi sở hữu nguồn lực tài chính vững mạnh để đầu tư vào hệ thống máy móc hiện đại và đội ngũ nhân sự chuyên môn cao.
                        </p>
                        <p>
                            Chúng tôi vận hành <strong>Phòng Thí nghiệm Chuyên ngành Xây dựng</strong> đạt chuẩn, đáp ứng đầy đủ các tiêu chuẩn khắt khe về năng lực thực hiện các phép thử phục vụ kiểm soát chất lượng công trình cho các dự án giao thông, dân dụng và công nghiệp.
                        </p>
                    </div>
                </div>

                <!-- Box Năng lực thử nghiệm -->
                <div class="bg-[#f0f9ff] p-6 md:p-8 rounded-xl border border-[#e0f2fe] relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-[#0088cc]"></div>
                    <h3 class="text-[#003366] font-black uppercase text-sm md:text-base mb-6 flex items-center gap-3">
                        <span class="w-8 h-[2px] bg-[#0088cc]"></span>
                        Năng lực thử nghiệm trọng tâm
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                        <div class="flex items-center gap-3 text-gray-700 font-medium">
                            <i class="fa-solid fa-circle-check text-[#0088cc]"></i>
                            <span>Thử nghiệm Bê tông & Xi măng</span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-700 font-medium">
                            <i class="fa-solid fa-circle-check text-[#0088cc]"></i>
                            <span>Thử nghiệm Đất, Cát & Đá</span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-700 font-medium">
                            <i class="fa-solid fa-circle-check text-[#0088cc]"></i>
                            <span>Thử nghiệm Kim loại & Mối hàn</span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-700 font-medium">
                            <i class="fa-solid fa-circle-check text-[#0088cc]"></i>
                            <span>Thí nghiệm kiểm định hiện trường</span>
                        </div>
                    </div>
                </div>

                <a href="{{ $profileUrl }}" class="inline-flex items-center gap-3 bg-[#0088cc] hover:bg-[#003366] text-white font-bold uppercase py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    Chi tiết Hồ sơ Năng lực <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>

            <!-- Cột phải: Các thẻ tính năng -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Thẻ 1 -->
                <div class="bg-gray-50 p-8 rounded-lg border-l-4 border-[#0088cc] shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="text-[#1e293b] font-black uppercase text-base mb-3">Thiết bị hiện đại</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Hệ thống máy nén, máy kéo và các thiết bị đo lường được hiệu chuẩn định kỳ, đảm bảo kết quả thí nghiệm đạt độ tin cậy cao nhất.
                    </p>
                </div>

                <!-- Thẻ 2 -->
                <div class="bg-gray-50 p-8 rounded-lg border-l-4 border-[#E27121] shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="text-[#1e293b] font-black uppercase text-base mb-3">Đội ngũ chuyên môn</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Các kỹ sư và thí nghiệm viên có trình độ chuyên môn cao, am hiểu sâu sắc các quy chuẩn và tiêu chuẩn TCVN hiện hành.
                    </p>
                </div>

                <!-- Thẻ 3 -->
                <div class="bg-gray-50 p-8 rounded-lg border-l-4 border-[#334155] shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="text-[#1e293b] font-black uppercase text-base mb-3">Pháp lý minh bạch</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Hoạt động dựa trên Giấy chứng nhận đủ điều kiện hoạt động thí nghiệm chuyên ngành được cơ quan chức năng có thẩm quyền phê duyệt.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-16 md:py-24 bg-[#003366] text-white overflow-hidden relative">
    <div class="absolute right-0 top-0 w-1/2 h-full bg-[#004080] opacity-50" style="clip-path: polygon(20% 0, 100% 0, 100% 100%, 0% 100%);"></div>

    <div class="max-w-7xl mx-auto px-4 relative z-10 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h4 class="text-[#E27121] font-bold uppercase tracking-widest text-sm mb-2">Tiềm Lực Nội Tại</h4>
            <h2 class="text-3xl md:text-4xl font-black uppercase mb-8 leading-snug">
                Năng Lực Nhân Sự <br> & Trang Thiết Bị
            </h2>
            <div class="space-y-8">
                <div class="flex gap-5 items-start">
                    <div class="w-12 h-12 bg-[#E27121] shrink-0 flex items-center justify-center rounded-lg text-xl font-black shadow-lg">1</div>
                    <div>
                        <h3 class="text-xl font-bold mb-2">Nhân sự chuyên môn cao</h3>
                        <p class="text-gray-300 leading-relaxed">Đội ngũ kỹ sư khảo sát, kiểm định và thí nghiệm viên dày dặn kinh nghiệm, được đào tạo chuyên sâu và có đầy đủ chứng chỉ hành nghề, đảm bảo tính chính xác và trung thực trong từng số liệu kỹ thuật.</p>
                    </div>
                </div>
                <div class="flex gap-5 items-start">
                    <div class="w-12 h-12 bg-[#E27121] shrink-0 flex items-center justify-center rounded-lg text-xl font-black shadow-lg">2</div>
                    <div>
                        <h3 class="text-xl font-bold mb-2">Trang thiết bị hiện đại</h3>
                        <p class="text-gray-300 leading-relaxed">Sở hữu hệ thống máy thí nghiệm chuyên ngành xây dựng (LAS-XD), thiết bị khảo sát địa chất, máy toàn đạc điện tử, GPS RTK và các thiết bị đo lường hiện trường được hiệu chuẩn định kỳ.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <img src="{{ asset('images/da1.jpg') }}" onerror="this.src='{{ asset('images/da1.jpg') }}'" class="w-full h-48 md:h-60 object-cover rounded-lg shadow-lg hover:scale-105 transition duration-500" alt="Máy móc thiết bị">
            <img src="{{ asset('images/da5.jpg') }}" class="w-full h-48 md:h-60 object-cover rounded-lg shadow-lg mt-8 hover:scale-105 transition duration-500" alt="Thiết bị phòng thí nghiệm">
            <img src="{{ asset('images/da3.jpg') }}" class="w-full h-48 md:h-60 object-cover rounded-lg shadow-lg -mt-8 hover:scale-105 transition duration-500" alt="Dự án khảo sát">
            <img src="{{ asset('images/da4.png') }}" onerror="this.src='{{ asset('images/banner.jpg') }}'" class="w-full h-48 md:h-60 object-cover rounded-lg shadow-lg hover:scale-105 transition duration-500" alt="Kỹ sư hiện trường">
        </div>
    </div>
</section>



<section class="py-16 md:py-20 bg-white border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h4 class="text-[#E27121] font-bold uppercase tracking-widest text-sm mb-2">Hồ sơ pháp lý</h4>
        <h2 class="text-[#003366] text-3xl font-black uppercase mb-6">Chứng Chỉ Năng Lực Xây Dựng</h2>
        <p class="text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
            Công ty An Biên tự hào đáp ứng đầy đủ các tiêu chuẩn khắt khe nhất của Nhà nước về điều kiện năng lực hoạt động xây dựng trong các lĩnh vực giao thông, thủy lợi và dân dụng.
        </p>

        <a href="{{ $profileUrl }}" class="inline-flex items-center gap-3 bg-[#003366] hover:bg-[#E27121] text-white font-bold uppercase py-4 px-10 rounded shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
            <i class="fa-solid fa-file-pdf text-2xl"></i> Xem & Tải Hồ Sơ Năng Lực (PDF)
        </a>
    </div>
</section>
@endsection