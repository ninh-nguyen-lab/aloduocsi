@section('custom-css')
<link rel="stylesheet" href="/frontend/css/app.css">
@endsection
@extends('layouts.main')
@section('main-content')
<main>
    <section class="lc__gpdk lc-delivery lc__font-custom">
        <div class="container">
            <ol class="breadcrumb m-t-8 m-b-12 m-t-md-0 m-b-md-0">
                <li class="breadcrumb-item">
                    <a class="link" href="/">Trang chủ</a>
                </li>
                <li class="breadcrumb-item">
                    <a class="link">Giới thiệu nhà thuốc</a>
                </li>
            </ol>
            <div class="lc__section p-t-32 p-t-md-16">
                <div class="row">
                    <div class="col-4 block-none">
                        <div class="tab-rule">
                            <h2 class="ppc-typhography ppc-typography-heading5 m-b-16">Tất cả bài viết trong danh
                                mục</h2>
                            <div class="tab__list">
                                <ul class="tab__list-wrapper js-rule" id='top-menu'>
                                    @foreach ($documents as $doc_item)
                                    <li class="tab__list-item fs-p-16 {{ ($doc_item->slug == $slug) ? "active" : ""}}">
                                        <a href="/tai-lieu/{{ $doc_item->slug }}" class="fs-p-16">
                                            <i class="fa fa-file-text fs-ui-16 m-r-4"></i>
                                            {{ $doc_item->name }}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-8 col-md-12">
                        <h1 class="ppc-typography-heading1 paragraph-padding" id="quychehoatdong">
                            {{ $document->name }}
                        </h1>
                        <div class="rules-1">
                            {!! $document->content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="p-y-40 p-y-md-16">
    @include('widgets.section-method')
</div>
</main>
@endsection
@section('custom-scripts')
@endsection