@section('custom-css')
@endsection
@extends('layouts.main')
@section('main-content')
<div class="lc-detail bg-white">
    <div class="container">
        <ol class="breadcrumb m-t-12 m-b-12 m-t-md-0 m-b-md-16">
            <li class="breadcrumb-item">
                <a href="/" class="link">Trang chủ</a>
            </li>
        </ol>
    </div>
    <div class="detail">
        <div class="detail_main p-b-32  p-b-md-16">
            <div class="container">
                <div class="row">
                    <div class="col-3 col-md-12">
                        <div class="table-content bg-gray-100 radius-12 sticky-top m-b-md-16">
                            <div
                                class="table-content_head js-dropdown fs-p-16 f-w-500 txt-gray-800 box-b-2 fs-p-md-18 p-y-12 p-x-16 p-y-md-6 p-x-md-10">
                                <i class="fa fa-list fs-ui-12 txt-white m-r-8 circle bg-gray list"></i>
                                <i class="ic-bookmark fs-ui-12 txt-gray m-r-8 bookmark"></i>
                                <span class="table-heading f-w-500">Nội Dung Chính</span>
                                <span class="fa fa-chevron-down fs-ui-14 txt-gray dropdown-ic none-block"></span>
                            </div>
                            <nav class="tab-navigation" id="navigation">
                                <ul class="p-x-8 p-y-8 p-x-md-0 p-y-md-0">
                                    <li>
                                        <a to-scroll=".typho-MoTaSanPham" href="#motasanpham" class="active">
                                            Mô tả sản phẩm
                                        </a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-ChiDinh" href="#chidinh">Chỉ định</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-ChongChiDinh" href="#chongchidinh">Chống chỉ định</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-LieuDung" href="#lieudung">Liều lượng & cách dùng</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-TacDungPhu" href="#tacdungphu">Tác dụng phụ</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-LuuY" href="#luuy">Lưu ý</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-QuaLieu" href="#qualieu">Quá liều & quên liều</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-DuocLucHoc" href="#duocluchoc">Dược lực học</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-CoCheHoatDong" href="#cochehoatdong">Dược Động Học</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-TuongTacThuoc" href="#tuongtacthuoc">Tương tác thuốc</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".typho-NguonThamKhao" href="#nguonthamkhao">Nguồn tham khảo</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-8 col-md-12">
                        <section class="generic-drugs generic__sumary m-b-32 typho-MoTaSanPham" id="motasanpham">
                            <div class="detail-wrap-heading m-b-8">
                                <h1 class="txt-primary-700">
                                    {{ $substance->headline }}
                                </h1>
                            </div>
                            <p class="m-b-8"><strong>Tên thường gọi:</strong> {{ $substance->name }}</p>
                            <p class="m-b-8"><strong>Tên gọi khác:</strong></p>
                            <table class="table table-lg table-striped table-border table-radius">
                                <tbody>
                                    @foreach ($substance->other_name as $orther_name)
                                    <tr>
                                        <td>{{ $orther_name->name }}</td>
                                        <td>{{ $orther_name->content }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </section>
                        <section class="generic-drugs generic__detail">
                            <h2 class="heading-drugs" id="motasanpham">{{ $substance->name }} Là Gì?</h2>
                            {!! $substance->description !!}
                        </section>
                        <section class="generic-drugs generic__point typho-ChiDinh">
                            <h2 class="heading-drugs" id="chidinh">Chỉ Định Của {{ $substance->name }}</h2>
                            {!! $substance->assign !!}
                        </section>
                        <section class="generic-drugs generic__contraindications typho-ChongChiDinh">
                            <h2 class="heading-drugs" id="chongchidinh">Chống Chỉ Định Của {{ $substance->name }}</h2>
                            {!! $substance->contraindications !!}
                        </section>
                        <section class="generic-drugs generic__use typho-LieuDung border-none-drug">
                            <h2 class="heading-drugs" id="lieudung">Liều Lượng & Cách Dùng Của {{ $substance->name }}
                            </h2>
                            {!! $substance->used !!}
                        </section>
                        <section class="generic-drugs generic__sideeffect typho-TacDungPhu border-none-drug">
                            <div class="alert alert-md alert-warning alert-default alert-des alert-full-text col">
                                <h2 class="alert-head heading-drugs" id="tacdungphu">
                                    <i class="ic-exclamation  alert-ic bg-warning"></i>
                                    <span class="">Tác dụng phụ của {{ $substance->name }}</span>
                                </h2>
                                <div class="alert-description txt-gray-700">
                                    {!! $substance->side_effects !!}
                                </div>
                            </div>
                        </section>
                        <section class="generic-drugs generic__overdose typho-LuuY">
                            <h2 class="heading-drugs" id="luuy">Lưu Ý Khi Sử Dụng {{ $substance->name }}</h2>
                            {!! $substance->note !!}
                        </section>
                        <section class="generic-drugs generic__overdose typho-QuaLieu">
                            <h2 class="heading-drugs" id="qualieu">Quá Liều & Quên Liều {{ $substance->name }}</h2>
                            {!! $substance->overdose !!}
                        </section>
                        <section class="generic-drugs generic__pharmacodynamic typho-DuocLucHoc">
                            <h2 class="heading-drugs" id="duocluchoc">Dược Lực Học (Cơ chế tác động)</h2>
                            {!! $substance->pharmacodynamic !!}
                        </section>
                        <section class="generic-drugs generic__Pharmacokinetics typho-CoCheHoatDong">
                            <h2 class="heading-drugs" id="cochehoatdong">Dược Động Học</h2>
                            {!! $substance->pharmacokinetics !!}
                        </section>
                        <section class="generic-drugs generic__interaction typho-TuongTacThuoc">
                            <h2 class="heading-drugs" id="tuongtacthuoc">Tương Tác Thuốc</h2>
                            {!! $substance->interactive !!}
                        </section>
                        <section class="generic-drugs generic__reference typho-NguonThamKhao">
                            <h2 class="heading-drugs" id="nguonthamkhao">Nguồn Tham Khảo</h2>
                            <html>

                            <body>
                                {!! $substance->consult !!}
                            </body>

                            </html>
                        </section>
                        <div class="callout before col m-b-24 m-b-md-24">
                            <div class="callout-content">
                                Mọi thông tin trên đây chỉ mang tính chất tham khảo. Việc sử dụng thuốc phải tuân
                                theo hướng dẫn của
                                bác sĩ chuyên môn.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script src="/frontend/js/fn_generic.js"></script>
@endsection