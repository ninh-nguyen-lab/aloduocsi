@section('custom-css')
@endsection
@extends('layouts.main')
@section('main-content')
<div class="lc-detail bg-white">
    <div class="container">
        <ol class="breadcrumb m-t-8 m-b-12 m-t-md-0 m-b-md-16">
            <li class="breadcrumb-item">
                <a href="/" class="link">Trang chủ</a>
            </li>
            <li class="breadcrumb-item">
                <a class="txt-gray-700" style="cursor: default">Dược liệu</a>
            </li>
            <li class="breadcrumb-item disable-link">
                <a class="txt-gray-700" style="cursor: default">{{ $medicine->name }}</a>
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
                                        <a to-scroll=".medicine__description" href="#motasanpham" class="active">Mô
                                            tả dược liệu</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".medicine__chemical" href="#thanhphanhoahoc">Thành phần hóa
                                            học</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".medicine__pharmacological" href="#tacdungduocli">Tác dụng
                                            dược lý</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".medicine__amount" href="#lieudung">Liều dùng, cách dùng</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".medicine__use" href="#luuy">Lưu ý khi sử dụng</a>
                                    </li>
                                    <li>
                                        <a to-scroll=".medicine__reference" href="#thamkhao">Nguồn tham khảo</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-8 col-md-12">
                        <div class="typography-default">
                            <section class="medicine__section medicine__summary m-b-24 generic-drugs ">
                                <div class="detail-wrap-heading m-b-32 m-b-md-24">
                                    <h1 class="ppc-typography-heading2 fs-p-md-20 txt-primary-700 m-b-8">
                                        {{ $medicine->sub_title }}
                                    </h1>
                                </div>
                                <p class="m-b-8"><strong>Mô tả ngắn: </strong>{!! $medicine->description !!}</p>
                            </section>
                            <section class="medicine__section medicine__description generic-drugs ">
                                <h2 class="ppc-typography-heading4 fs-p-md-18 m-b-12 heading__medicine"
                                    id="motasanpham">
                                    Mô Tả Dược Liệu
                                </h2>
                                {!! $medicine->content !!}
                            </section>
                            <section class="medicine__section medicine__chemical">
                                <h2 class="ppc-typography-heading4 fs-p-md-18 m-b-12 heading__medicine"
                                    id="thanhphanhoahoc">Thành Phần Hóa Học Của {{ $medicine->name }}</h2>
                                    {!! $medicine->element !!}
                            </section>
                            <section class="medicine__section medicine__pharmacological">
                                <h2 class="ppc-typography-heading4 fs-p-md-18 m-b-12 heading__medicine"
                                    id="tacdungduocli">Tác Dụng Dược Lý Của {{ $medicine->name }}</h2>
                                    {!! $medicine->function !!}
                            </section>
                            <section class="medicine__section medicine__amount">
                                <h2 class="ppc-typography-heading4 fs-p-md-18 m-b-12 heading__medicine"
                                    id="lieudung">Liều Dùng, Cách Dùng Của {{ $medicine->name }}
                                </h2>
                                {!! $medicine->used !!}
                            </section>
                            <section class="medicine__section medicine__pharmaceuticalname">
                                <h2 class="ppc-typography-heading4 fs-p-md-18 m-b-12 heading__medicine"
                                    id="baithuoc">Bài Thuốc Có {{ $medicine->name }}</h2>
                                    {!! $medicine->remedy !!}
                            </section>
                            <section class="medicine__section medicine__use">
                                <h2 class="ppc-typography-heading4 fs-p-md-18 m-b-12 heading__medicine" id="luuy">
                                    Lưu Ý Khi Sử Dụng {{ $medicine->name }}</h2>
                                    {!! $medicine->note !!}
                            </section>
                            <section class="medicine__section medicine__reference">
                                <h2 class="ppc-typography-heading4 m-b-24 heading__medicine" id="thamkhao">
                                    Nguồn Tham Khảo
                                </h2>
                                {!! $medicine->consult !!}
                            </section>
                            <div class="callout before col m-b-24 m-b-md-16">
                                <div class="callout-content">
                                    Mọi thông tin trên đây chỉ mang tính chất tham khảo. Việc sử dụng dược liệu phải
                                    tuân theo hướng dẫn
                                    của bác sĩ chuyên
                                    môn.
                                </div>
                            </div>
                            <div class="lc__card-drug">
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
<script src="/frontend/js/fn_duoclieu.js"></script>
@endsection