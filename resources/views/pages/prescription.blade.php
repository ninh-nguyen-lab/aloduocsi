@section('custom-css')
<link rel="stylesheet" href="/frontend/css/dat-thuoc.css" />
@endsection
@extends('layouts.main')
@section('main-content')
<section class="lc__main relative p-y-40 p-y-md-24 bg-white overflow-hidden section-uploader">
    <div class="lc__section section-bg position-absolute top-0 right-0 left-0">
        <picture>
            <source media="(max-width: 992px)" srcset="/frontend/images/bg-donthuoc-mb.png">
            <img src="/frontend/images/bg-donthuoc.png" alt="">
        </picture>
    </div>
    <div class="lc__section section-heading">
        <div class="container">
            <div class="lc__head txt-center m-b-32 txt-white m-b-md-24 ">
                <h1 class="lc__title m-b-8 txt-white fs-p-32 fs-p-md-24 f-w-500">
                    Mua Thuốc <br class="none-block">Dễ Dàng Tại AloDuocSi
                </h1>
                <div class="lc__desc fs-p-16 fs-p-md-14">
                    Đến với AloDuocSi, bạn sẽ mua được đúng loại thuốc
                    <br>theo đơn cùng dịch vụ tư vấn đến từ đội ngũ dược sĩ
                </div>
            </div>
        </div>
    </div>
    <div class="lc__section section-box">
        <div class="lc__body radius-12 box-full bg-white p-x-40 p-y-24 p-x-md-16 p-y-md-16 m-x-md-10">
            <div class="lc__body-content">
                <div class="lc__uploader-wrap m-b-16">
                    <div class="lc__uploader radius-12 p-x-24 p-y-24 txt-center p-x-md-0 p-y-md-0">
                        <div class="row">
                            <div class="col body-col col-md-12 p-x-md-16">
                                <div class="lc__uploader-left m-b-md-16 p-x-md-12 p-y-md-14">
                                    <div class="lc__uploader-icon m-r-md-24"><i class="fa fa-heartbeat"></i></div>
                                    <div class="lc__uploader-content">
                                        <p class="fs-p-16 f-w-500 txt-gray-700 m-b-4">Nhập theo tên thuốc</p><a
                                            class="btn btn-primary btn-sm circle btn-xs-md">Thêm thuốc</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto col-md-12 u-flex justify-center align-items-center">
                                <div class="lc__line"></div>
                            </div>
                            <div class="col col-md-12 p-x-md-16">
                                <div class="lc__uploader-right p-x-md-12 p-y-md-14">
                                    <div class="lc__uploader-icon m-r-md-24"><i class="fa fa-picture-o"></i></div>
                                    <div class="lc__uploader-content">
                                        <p class="fs-p-16 f-w-500 txt-gray-700 m-b-4">Gửi ảnh chụp đơn thuốc</p>
                                        <a class="btn btn-primary btn-sm circle m-b-4 btn-xs-md relative btn-uploader"><input
                                                type="file" id="upload_file" multiple="" accept=".jpg,.jpeg,.png">Chọn
                                            ảnh tải lên</a>
                                        <div class="lc__mess txt-gray fs-p-14">Định dạng <strong class="f-w-500">jpg,
                                                jpeg,
                                                png</strong>. <br class="none-block"> Dung lượng <strong
                                                class="f-w-500">10MB, tối đa 3
                                                ảnh</strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lc__card-bot">
                    <div class="lc__gallery-wrap">
                        <div class="lc__gallery upload-gallery m-b-16 js-gallery" id="list-gallery">
                            <div class="lc__gallery-item js-gallery-item gallery-item"
                                data-src="blob:https://nhathuoclongchau.com.vn/87b20ebf-d5d1-4378-9125-667be0df312a"
                                data-sub-html="100g-banh-trang-gao-lut-bao-nhieu-calo-an-co-map-khong-FdmFH-1671856756_medium.jpeg"
                                data-exthumbimage="blob:https://nhathuoclongchau.com.vn/87b20ebf-d5d1-4378-9125-667be0df312a">
                                <img alt="100g-banh-trang-gao-lut-bao-nhieu-calo-an-co-map-khong-FdmFH-1671856756_medium.jpeg"
                                    src="blob:https://nhathuoclongchau.com.vn/87b20ebf-d5d1-4378-9125-667be0df312a"
                                    class="item-thumb" hidden="">
                                <div
                                    class="relative border-full radius-12 p-y-8 p-l-8 p-r-10 p-t-md-6 p-b-md-0 p-x-md-8 ">
                                    <div class="u-flex p-b-md-6">
                                        <div class="lc__gallery-picture m-r-8 relative">
                                            <picture class="block cursor-pointer "><img
                                                    src="blob:https://nhathuoclongchau.com.vn/87b20ebf-d5d1-4378-9125-667be0df312a"
                                                    alt="100g-banh-trang-gao-lut-bao-nhieu-calo-an-co-map-khong-FdmFH-1671856756_medium.jpeg"
                                                    class="radius-8 img-responsive"></picture>
                                        </div>
                                        <div class="col p-x-0">
                                            <div class="lc__gallery-info u-flex flex-column justify-center">
                                                <div class="lc__gallery-name txt-gray-700 p-r-md-8">
                                                    100g-banh-trang-gao-lut-bao-nhieu-calo-an-co-map-khong-FdmFH-1671856756_medium.jpeg
                                                </div>
                                                <div class="progress-success progress-sm progress-line m-t-8"
                                                    style="height: 4px; display: none;">
                                                    <div class="progress-bar" style="width: 100%;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="lc__link-group position-absolute" style="display: block;">
                                        <div class="u-flex justify-center align-items-center group-btn"><span
                                                class="link p-y-md-10 js--trigger-gallery">Xem ảnh</span><span
                                                class="txt-gray-400 m-x-8"><i
                                                    class="block-none font-style-normal">|</i></span><span
                                                class="link p-y-md-10 js-remove">Xoá</span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="lc__gallery-item js-gallery-item gallery-item"
                                data-src="blob:https://nhathuoclongchau.com.vn/70f67ef9-3559-4aec-baed-9b63fa99c163"
                                data-sub-html="bot-san-day-co-tac-dung-gi-voi-da-mat-cach-lam-dep-voi-bot-san-day-ma-chi-em-nen-biet-Sfmpw-1671762632_small.jpg"
                                data-exthumbimage="blob:https://nhathuoclongchau.com.vn/70f67ef9-3559-4aec-baed-9b63fa99c163">
                                <img alt="bot-san-day-co-tac-dung-gi-voi-da-mat-cach-lam-dep-voi-bot-san-day-ma-chi-em-nen-biet-Sfmpw-1671762632_small.jpg"
                                    src="blob:https://nhathuoclongchau.com.vn/70f67ef9-3559-4aec-baed-9b63fa99c163"
                                    class="item-thumb" hidden="">
                                <div
                                    class="relative border-full radius-12 p-y-8 p-l-8 p-r-10 p-t-md-6 p-b-md-0 p-x-md-8 ">
                                    <div class="u-flex p-b-md-6">
                                        <div class="lc__gallery-picture m-r-8 relative">
                                            <picture class="block cursor-pointer "><img
                                                    src="blob:https://nhathuoclongchau.com.vn/70f67ef9-3559-4aec-baed-9b63fa99c163"
                                                    alt="bot-san-day-co-tac-dung-gi-voi-da-mat-cach-lam-dep-voi-bot-san-day-ma-chi-em-nen-biet-Sfmpw-1671762632_small.jpg"
                                                    class="radius-8 img-responsive"></picture>
                                        </div>
                                        <div class="col p-x-0">
                                            <div class="lc__gallery-info u-flex flex-column justify-center">
                                                <div class="lc__gallery-name txt-gray-700 p-r-md-8">
                                                    bot-san-day-co-tac-dung-gi-voi-da-mat-cach-lam-dep-voi-bot-san-day-ma-chi-em-nen-biet-Sfmpw-1671762632_small.jpg
                                                </div>
                                                <div class="progress-success progress-sm progress-line m-t-8"
                                                    style="height: 4px; display: none;">
                                                    <div class="progress-bar" style="width: 100%;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="lc__link-group position-absolute" style="display: block;">
                                        <div class="u-flex justify-center align-items-center group-btn"><span
                                                class="link p-y-md-10 js--trigger-gallery">Xem ảnh</span><span
                                                class="txt-gray-400 m-x-8"><i
                                                    class="block-none font-style-normal">|</i></span><span
                                                class="link p-y-md-10 js-remove">Xoá</span></div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="lg-react-element css_custom-gallery__3lHKO"><a class="item-gallery"
                                        data-src="blob:https://nhathuoclongchau.com.vn/87b20ebf-d5d1-4378-9125-667be0df312a"
                                        data-sub-html="100g-banh-trang-gao-lut-bao-nhieu-calo-an-co-map-khong-FdmFH-1671856756_medium.jpeg"
                                        id="item-0" data-lg-id="a33a4d27-60ee-42ef-9a24-45a81b4b4d59"><img
                                            src="blob:https://nhathuoclongchau.com.vn/87b20ebf-d5d1-4378-9125-667be0df312a"
                                            alt="100g-banh-trang-gao-lut-bao-nhieu-calo-an-co-map-khong-FdmFH-1671856756_medium.jpeg"
                                            class="radius-8 img-responsive"></a><a class="item-gallery"
                                        data-src="blob:https://nhathuoclongchau.com.vn/70f67ef9-3559-4aec-baed-9b63fa99c163"
                                        data-sub-html="bot-san-day-co-tac-dung-gi-voi-da-mat-cach-lam-dep-voi-bot-san-day-ma-chi-em-nen-biet-Sfmpw-1671762632_small.jpg"
                                        id="item-1" data-lg-id="43b34cc1-1ea6-44e6-b27e-4cf565ad1686"><img
                                            src="blob:https://nhathuoclongchau.com.vn/70f67ef9-3559-4aec-baed-9b63fa99c163"
                                            alt="bot-san-day-co-tac-dung-gi-voi-da-mat-cach-lam-dep-voi-bot-san-day-ma-chi-em-nen-biet-Sfmpw-1671762632_small.jpg"
                                            class="radius-8 img-responsive"></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="form">
                        <div class="form-groups m-b-16 p-t-md-8">
                            <div class="u-flex flex-wrap no-gutters check-form ">
                                <div class="radio radio-sm m-r-16  css_radio__V82mg"><label
                                        class="u-flex align-items-center label-text" for="male"><input type="radio"
                                            name="gender" id="male" class="p-b-2" value="Anh">Anh</label></div>
                                <div class="radio radio-sm "><label class="u-flex align-items-center abel-text"
                                        for="female"><input type="radio" name="gender" id="female" class="p-b-2"
                                            value="Chị">Chị</label></div>
                                <div class="col-12">
                                    <div class="alert alert-md alert-danger alert-des m-t-8 alert-sm-md is-alert">
                                        <i class="ic-minus alert-ic-md bg-danger alert-ic-sm-md"></i><span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="lc__card-form m-b-16">
                                <div class="row cs-row">
                                    <div class="col-6 col-md-12 p-x-8">
                                        <div class="form-group js-info m-t-12">
                                            <div class="">
                                                <div class="form-group js-info m-t-12"><input
                                                        class="Input_input__0WIGz Input_input__0WIGz " type="text"
                                                        placeholder="Nhập họ và tên*" name="name" maxlength="60"
                                                        value=""></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-12 p-x-8">
                                        <div class="form-group js-info m-t-12">
                                            <div class="">
                                                <div class="form-group js-info m-t-12"><input
                                                        class="Input_input__0WIGz Input_input__0WIGz " type="text"
                                                        placeholder="Nhập số điện thoại*" name="phone" maxlength="10"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="lc__card-dropdown">
                                <div class="lc__tit-name txt-gray-700 fs-p-18 f-w-500 m-b-12">Địa chỉ nhận hàng
                                </div>
                                <div class="row sectionTPQuan triggersectionTPQuan cs-row">
                                    <div class="col p-x-8 col-md-12">
                                        <div tabindex="0" class="Select_container__4vlwC "><span
                                                class="Select_value__af9Nr">Hồ Chí
                                                Minh</span>
                                            <div class="Select_caret__VitCe"></div>
                                            <div class="Select_drop-down-container__OArX2 ">
                                                <div class="Select_search__cki_j"><span
                                                        class="Select_search-icon__0NfL8"><i
                                                            class="ic-search icon-sm"></i></span><input type="text"
                                                        placeholder="Nhập tìm thành phố" value="">
                                                </div>
                                                <ul class="Select_options__lQVkY">
                                                    <li class="Select_option__kf3es Select_selected__P6e6P">
                                                        <span>Hồ Chí Minh</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Hà Nội</span></li>
                                                    <li class="Select_option__kf3es "><span>Đà Nẵng</span></li>
                                                    <li class="Select_option__kf3es "><span>Cần Thơ</span></li>
                                                    <li class="Select_option__kf3es "><span>Hải Phòng</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh An Giang</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bình
                                                            Dương</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bình
                                                            Định</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bắc
                                                            Giang</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bắc Kạn</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bạc Liêu</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bắc Ninh</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bình
                                                            Phước</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bà Rịa - Vũng
                                                            Tàu</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bến Tre</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Bình
                                                            Thuận</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Cao Bằng</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Cà Mau</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Điện
                                                            Biên</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Đắk Lắk</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Đồng Nai</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Đăk Nông</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Đồng
                                                            Tháp</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Gia Lai</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Hòa Bình</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Hải
                                                            Dương</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Hà Giang</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Hà Nam</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Hà Tĩnh</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Thừa Thiên
                                                            Huế</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Hậu
                                                            Giang</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Hưng Yên</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Kiên
                                                            Giang</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Khánh
                                                            Hòa</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Kon Tum</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Long An</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Lào Cai</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Lai Châu</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Lâm Đồng</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Lạng Sơn</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Nghệ An</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Ninh
                                                            Bình</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Nam Định</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Ninh
                                                            Thuận</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Phú Thọ</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Phú Yên</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Quảng
                                                            Bình</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Quảng
                                                            Ninh</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Quảng
                                                            Ngãi</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Quảng
                                                            Nam</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Quảng
                                                            Trị</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Sơn La</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Sóc
                                                            Trăng</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Thái
                                                            Bình</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Tiền
                                                            Giang</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Thanh
                                                            Hóa</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Tây Ninh</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Thái
                                                            Nguyên</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Tuyên
                                                            Quang</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Trà Vinh</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Vĩnh
                                                            Long</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Vĩnh
                                                            Phúc</span></li>
                                                    <li class="Select_option__kf3es "><span>Tỉnh Yên Bái</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col p-x-8 col-md-12 m-t-md-12">
                                        <div tabindex="0" class="Select_container__4vlwC "><span
                                                class="Select_value__af9Nr">Quận
                                                3</span>
                                            <div class="Select_caret__VitCe"></div>
                                            <div class="Select_drop-down-container__OArX2 ">
                                                <div class="Select_search__cki_j"><span
                                                        class="Select_search-icon__0NfL8"><i
                                                            class="ic-search icon-sm"></i></span><input type="text"
                                                        placeholder="Nhập tìm quận huyện" value="">
                                                </div>
                                                <ul class="Select_options__lQVkY">
                                                    <li class="Select_option__kf3es "><span>Quận 1</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 2</span></li>
                                                    <li class="Select_option__kf3es Select_selected__P6e6P">
                                                        <span>Quận 3</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Quận 4</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 5</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 6</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 7</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 8</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 9</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 10</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 11</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận 12</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận Bình
                                                            Thạnh</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận Bình Tân</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Quận Gò Vấp</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Quận Phú
                                                            Nhuận</span></li>
                                                    <li class="Select_option__kf3es "><span>Quận Tân Bình</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Quận Tân Phú</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Thành phố Thủ
                                                            Đức</span></li>
                                                    <li class="Select_option__kf3es "><span>Huyện Bình
                                                            Chánh</span></li>
                                                    <li class="Select_option__kf3es "><span>Huyện Củ Chi</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Huyện Cần Giờ</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Huyện Hóc Môn</span>
                                                    </li>
                                                    <li class="Select_option__kf3es "><span>Huyện Nhà Bè</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="m-t-12">
                                    <div tabindex="0" class="Select_container__4vlwC "><span
                                            class="Select_value__af9Nr">Phường
                                            11</span>
                                        <div class="Select_caret__VitCe"></div>
                                        <div class="Select_drop-down-container__OArX2 ">
                                            <div class="Select_search__cki_j"><span class="Select_search-icon__0NfL8"><i
                                                        class="ic-search icon-sm"></i></span><input type="text"
                                                    placeholder="Nhập tìm phường xã" value=""></div>
                                            <ul class="Select_options__lQVkY">
                                                <li class="Select_option__kf3es "><span>Phường 8</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 7</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 14</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 12</span></li>
                                                <li class="Select_option__kf3es Select_selected__P6e6P">
                                                    <span>Phường 11</span>
                                                </li>
                                                <li class="Select_option__kf3es "><span>Phường 13</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 6</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 9</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 10</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 4</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 5</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 3</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 2</span></li>
                                                <li class="Select_option__kf3es "><span>Phường 1</span></li>
                                                <li class="Select_option__kf3es "><span>Phường Võ Thị Sáu</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="form-group m-t-12">
                                        <div class="">
                                            <div class="form-group js-info m-t-12"><input
                                                    class="Input_input__0WIGz Input_input__0WIGz " type="text"
                                                    placeholder="Nhập địa chỉ*" name="address" value=""></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group js-info m-t-12">
                                    <div class="form-item">
                                        <div class="Input_with-label__tddw2"><input
                                                class="Input_input__0WIGz Input_input-with-label__Q4whv " type="text"
                                                placeholder="Nhập lưu ý, ví dụ: Số phòng, tòa nhà..." name="description"
                                                value=""><span class="Input_input-label__8yO_r">Lưu ý</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="lc__btn lc__btn--cta txt-center p-t-8 p-t-md-0 js-submit"><button
                            class="md btn btn-primary btn-xl circle btn-lg-md">GỬI CHO DƯỢC SĨ</button></div>
                </div>
            </div>
        </div>
        <div class="lc-quytrinhxuly u-flex m-t-32 m-t-md-24">
            <div class="quytrinhxuly-img">
                <picture class="txt-center"><img src="/frontend/images/nhapdonthuoc-quytrinhxuly.png" alt=""></picture>
            </div>
            <div class="quytrinhxuly-content p-x-md-10">
                <div class="tit txt-gray-800 fs-p-20 f-w-500 fs-p-18 p-b-12">Quy trình xử lý thông tin</div>
                <ul>
                    <li class="fs-p-16 txt-gray-700 p-b-12"><span class="f-w-500 txt-primary-700">Bước 1:</span>
                        Quý khách vui
                        lòng chọn và điền các thông tin mua thuốc bên trên</li>
                    <li class="fs-p-16 txt-gray-700 p-b-12"><span class="f-w-500 txt-primary-700">Bước 2:</span>
                        Dược sĩ
                        chuyên môn của nhà thuốc sẽ gọi tư vấn cho Quý khách</li>
                    <li class="fs-p-16 txt-gray-700"><span class="f-w-500 txt-primary-700">Bước 3:</span> Quý
                        khách tới các
                        Nhà thuốc Long Châu gần nhất để được hỗ trợ mua hàng<p><strong class="f-w-500 txt-gray-700">Lưu
                                ý:</strong> Nếu mua thuốc kê đơn, vui lòng mang theo toa thuốc</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
@section('custom-scripts')
<script>
    $(document).ready(function () {
        $('#country-dropdown').on('change', function () {
            var country_id = this.value;
            $("#state-dropdown").html('');
            $.ajax({
                url: "{{url('get-states-by-country')}}",
                type: "POST",
                data: {
                    country_id: country_id,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result) {
                    $('#state-dropdown').html('<option value="">Quận/Huyện</option>');
                    $.each(result.states, function (key, value) {
                        $("#state-dropdown").append('<option value="' + value.code + '">' + value.full_name + '</option>');
                    });
                    $('#city-dropdown').html('<option value="">Chọn Quận/Huyện trước</option>');
                }
            });
        });
        $('#state-dropdown').on('change', function () {
            var state_id = this.value;
            $("#city-dropdown").html('');
            $.ajax({
                url: "{{url('get-cities-by-state')}}",
                type: "POST",
                data: {
                    state_id: state_id,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    $('#city-dropdown').html('<option value="">Chọn Phường/Xã</option>');
                    $.each(result.cities, function (key, value) {
                        $("#city-dropdown").append('<option value="' + value.code + '">' + value.full_name + '</option>');
                    });
                }
            });
        });
    });
</script>
@endsection