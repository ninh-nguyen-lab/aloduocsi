@section('custom-css')
<link rel="stylesheet" href="/frontend/css/blog.css">
<link rel="stylesheet" href="/frontend/css/app.css">
@endsection
@extends('layouts.main')
@section('main-content')
<main>
    <div class="bread cscn-br">
        <div class="container">
            <ol class="breadcrumb">
                <li>
                    <a href="/">Trang chủ</a>
                </li>
                <li class="active">
                    <a href="/bai-viet">Góc sức khỏe</a>
                </li>
            </ol>
        </div>
    </div>
    
    <div class="ss-chuyende-content">
        <div class="container">
            <div class="row r1">
                <div class="nav">
                    <ul>
                        <li class="home"><a href="/bai-viet">
                                <h1>Góc sức khỏe</h1>
                            </a>
                        </li>
                        @foreach ($categories as $category)
                        <li><a href="/bai-viet/{{ $category->slug }}">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="clearfix"></div>
                <div class="menu-mobile" style="background: #fff;">
                    <ul>
                        @foreach ($categories as $category)
                        <li style="color:#626262;">
                            <a href="bai-viet/{{ $category->slug }}">{{ $category->name }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="img-hover">
                    @foreach ($blogSlide as $blog_slide)
                    <div class="col-sm-6 col-xs-12 new1 a1">
                        <a href="bai-viet/{{ $blog_slide->id }}-{{ $blog_slide->slug }}.html"
                            class="chunga">
                            <div class="mau">
                                <img src="{{ $blog_slide->image }}"
                                    alt="{{ $blog_slide->headline }}"
                                    class="loaded">
                                <div class="tren">
                                    <div class="desc">
                                        <h3>{{ $blog_slide->headline }}</h3>
                                        <span>Ngày {{ $blog_slide->created_at->format('d-m-Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="ss-chuyende-news">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-xs-12 news-left">
                    <h2>Bài viết</h2>
                    @include('widgets.blog-row')
                    <ul class="pagination">
                        {{ $blogs->links("pagination::bootstrap-4") }}
                    </ul>
                </div>
                <div class="col-sm-4 col-xs-12 new-right">
                    <div class="wrap2 row">
                        <h3>Bài nổi bật</h3>
                        @foreach ($featuredBlog as $featured_blog)
                        <div class="col-sm-12 thumb">
                            <a href="/bai-viet/{{ $featured_blog->id }}-{{ $featured_blog->slug }}.html">
                                <img
                                    src="{{ $featured_blog->image }}"
                                    alt="{{ $featured_blog->headline }}"></a>
                            <a href="/bai-viet/{{ $featured_blog->id }}-{{ $featured_blog->slug }}.html">
                                <h3>{{ $featured_blog->headline }}</h3>
                            </a>
                            <span>Ngày {{ $featured_blog->created_at->format('d-m-Y') }}</span>
                            <p>
                                {!! $featured_blog->description !!}
                            </p>
                            <a href="/bai-viet/{{ $featured_blog->id }}-{{ $featured_blog->slug }}.html">Đọc tiếp</a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
@section('custom-scripts')
@endsection