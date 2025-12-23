@section('custom-css')
<link rel="stylesheet" href="/frontend/css/app.css">
<script src="/frontend/js/jquery.min.js"></script>
<link rel="stylesheet" href="/frontend/css/update-standard.css">
@endsection
@extends('layouts.main')
@section('main-content')
<main>
    <div class="lc-update-standard">
        <div class="cs-up-breadcrumd cs-breadcrumb-benh">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="/">Trang chủ</a></li>
                    <li><a href="/benh">Bệnh lý</a></li>
                </ul>
            </div>
        </div>
        <div class="lc-up-posts cs-up-benh">
            <div class="container">
                <div class="posts-wrapper clearfix">
                    <div class="nav-sidebar nav-des">
                        <nav class="nav-inside" id="nav-inside">
                            <div class="title">Mục lục</div>
                            <ul>
                                <li><a href="#section-1" class="active">Tìm hiểu chung</a></li>
                                <li><a href="#section-2">Triệu chứng</a></li>
                                <li><a href="#section-3">Nguyên nhân</a></li>
                                <li><a href="#section-4">Nguy cơ </a></li>
                                <li><a href="#section-5">Điều trị</a></li>
                                <li><a href="#section-6">Chế độ sinh hoạt</a></li>
                            </ul>
                        </nav>
                    </div>
                    <div class="content-main">
                        <div class="cs-base-custom cs-benh-heading">
                            <h1> {!! $sick_detail->headline !!} </h1>
                            <span class="time">Ngày {{ $sick_detail->created_at->format('d-m-Y') }}</span>
                            <div class="description">
                                {!! $sick_detail->description !!}
                            </div>
                        </div>
                        <div class="bar-dropdown">
                            <div class="bar-control">
                                <span class="text">Chỉ định</span>
                                <span class="icon"><i class="fas fa-chevron-down"></i></span>
                            </div>
                            <div class="bar-collapse">
                                <ul>
                                    <li><a href="#section-1">Tìm hiểu chung</a></li>
                                    <li><a href="#section-2">Triệu chứng</a></li>
                                    <li><a href="#section-3">Nguyên nhân</a></li>
                                    <li><a href="#section-4">Nguy cơ</a></li>
                                    <li><a href="#section-5">Điều trị</a></li>
                                    <li><a href="#section-6">Chế độ sinh hoạt</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="nav-sidebar nav-mb">
                            <nav class="nav-inside" id="nav-inside">
                                <div class="title">Mục lục</div>
                                <ul>
                                    <li><a href="#section-1" class="active">Tìm hiểu chung</a></li>
                                    <li>
                                        <a href="#section-2">Triệu chứng</a>
                                    </li>
                                    <li><a href="#section-3">Nguyên nhân</a></li>
                                    <li>
                                        <a href="#section-4">Nguy cơ </a>
                                    </li>
                                    <li><a href="#section-5">Điều trị</a></li>
                                    <li><a href="#section-6">Chế độ sinh hoạt</a></li>
                                </ul>
                            </nav>
                        </div>
                        <div class="cs-base-custom cs-benh-content">
                            <h2 id="section-1" class="">Tìm hiểu chung</h2>
                            {!! $sick_detail->content !!}
                            {{-- <div class="post-slide">
                                <div class="swiper-container gallery-top slide-benh-top swiper-container-initialized swiper-container-horizontal">
                                    <div class="swiper-wrapper" style="transform: translate3d(0px, 0px, 0px);">
                                        @foreach ($sick_detail->images as $key => $image)
                                        <div class="swiper-slide {{$key == 0 ? "swiper-slide-active" : ""}} {{$key == 1 ? "swiper-slide-next" : ""}}" style="width: 700px; margin-right: 10px;">
                                            <div class="swiper-slide-item">
                                                <img src="/storage/sicks/{{ $image->name }}" alt="{{ $image->name }}">
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>

                                    <div class="swiper-button-next icon-next" tabindex="0" role="button"
                                        aria-label="Next slide" aria-disabled="false"></div>
                                    <div class="swiper-button-prev icon-prev swiper-button-disabled" tabindex="0"
                                        role="button" aria-label="Previous slide" aria-disabled="true"></div>
                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                </div>
                                <div class="swiper-container gallery-thumbs slide-benh-thumb swiper-container-initialized swiper-container-horizontal">
                                    <div class="swiper-wrapper" style="transition-duration: 0ms; transform: translate3d(266.25px, 0px, 0px);">
                                        @foreach ($sick_detail->images as $key => $image)
                                        <div class="swiper-slide {{$key == 0 ? "swiper-slide-active" : ""}} {{$key == 1 ? "swiper-slide-next" : ""}}"
                                            style="width: 167.5px; margin-right: 10px;">
                                            <div class="swiper-slide-item">
                                                <img src="/storage/sicks/{{ $image->name }}" alt="{{ $image->name }}">
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                </div>
                            </div> --}}
                            <hr>
                            <h2 id="section-2">Triệu chứng thường gặp</h2>
                            {!! $sick_detail->symptom !!}
                            <hr>
                            <h2 id="section-3" class="active">Nguyên nhân gây bệnh</h2>
                            {!! $sick_detail->causes !!}
                            <hr>
                            <h2 id="section-4">Nguy cơ mắc phải</h2>
                            {!! $sick_detail->risks !!}
                            <hr>
                            <h2 id="section-5">Phương pháp chẩn đoán và điều trị</h2>
                            {!! $sick_detail->cure !!}
                            <hr>
                            <h2 id="section-6">Chế độ sinh hoạt và phòng ngừa</h2>
                            {!! $sick_detail->living_mode !!}
                            <hr>
                            <ul class="block-note">
                                <li>Mọi thông tin trên đây chỉ mang tính chất tham khảo. Việc sử dụng thuốc phải
                                    tuân theo hướng dẫn của bác sĩ chuyên môn.
                                </li>
                            </ul>
                        </div>
                        <div class="drop-more">
                            <div class="drop-control">
                                <span><i class="fa fa-chevron-down"></i></span> Nguồn tham khảo
                            </div>
                            <div class="drop-collapse">
                                <ul>
                                    <ol>
                                        {!! $sick_detail->reference !!}
                                    </ol>
                                </ul>
                            </div>
                        </div>
                        <div class="tags-item">
                            <span>Tags</span>
                            @foreach (explode(",", $sick_detail->tags) as $item)
                            <a href="#">{{ $item }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
@section('custom-scripts')
<script src="/frontend/js/update-standard.js"></script>
@endsection