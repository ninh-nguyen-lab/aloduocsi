@section('custom-css')
<link rel="stylesheet" href="/frontend/css/blog.css">
<link rel="stylesheet" href="/frontend/css/app.css">
@endsection
@extends('layouts.main')
@section('main-content')
<main>
    <div class="bread br-chuyende">
        <div class="container">
            <ol class="breadcrumb">
                <li>
                    <a href="/">Trang chủ</a>
                </li>
                <li>
                    <a href="/bai-viet">Góc sức khỏe</a>
                </li>
                @if (isset($category->parent))
                <li>
                    <a href="/bai-viet/{{ $category->parent->slug }}">
                        {{ $category->parent->name }}
                    </a>
                </li>
                <li class="active">
                    <a href="/bai-viet/{{ $category->parent->slug }}/{{ $category->slug }}">
                        {{ $category->name }}
                    </a>
                </li>
                @else
                <li class="active">
                    <a href="/bai-viet/{{ $category->slug }}">
                        {{ $category->name }}
                    </a>
                </li>
                @endif
            </ol>
        </div>
    </div>
    <div class="ss-chuyende-article-detail">
        <div class="container">
            <div class="row r1">
                <div class="col-sm-7 col-xs-12 col-sm-push-1 new-left post-detail">
                    <div class="r1-1">
                        <h1>{{ $blog->headline }}</h1>
                        <div class="detail">
                            <p>Ngày {{ $blog->created_at->format('d-m-Y') }}
                            </p>
                        </div>
                        <div class="list-title">
                            <ul>
                                @foreach ($relateBlog as $key => $relate_blog)
                                @if ($key != 0)
                                <li>
                                    <a href="/bai-viet/{{ $relate_blog->id }}-{{ $relate_blog->slug }}.html">
                                        {{ $relate_blog->headline }}
                                    </a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                        </div>
                        <p class="short-description">{!! $blog->description !!}</p>

                        <p>{!! $blog->content !!}</p>
                        <div class="tag">
                            <svg class="svg-inline--fa fa-tags fa-w-20" aria-hidden="true" data-prefix="fas"
                                data-icon="tags" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"
                                data-fa-i2svg="">
                                <path fill="currentColor"
                                    d="M497.941 225.941L286.059 14.059A48 48 0 0 0 252.118 0H48C21.49 0 0 21.49 0 48v204.118a48 48 0 0 0 14.059 33.941l211.882 211.882c18.744 18.745 49.136 18.746 67.882 0l204.118-204.118c18.745-18.745 18.745-49.137 0-67.882zM112 160c-26.51 0-48-21.49-48-48s21.49-48 48-48 48 21.49 48 48-21.49 48-48 48zm513.941 133.823L421.823 497.941c-18.745 18.745-49.137 18.745-67.882 0l-.36-.36L527.64 323.522c16.999-16.999 26.36-39.6 26.36-63.64s-9.362-46.641-26.36-63.64L331.397 0h48.721a48 48 0 0 1 33.941 14.059l211.882 211.882c18.745 18.745 18.745 49.137 0 67.882z">
                                </path>
                            </svg><!-- <i class="fas fa-tags"></i> -->
                            <ul>
                                @foreach (explode(",", $blog->tags) as $item)
                                <li><a href="#">{{$item}}</a>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="r1-2">
                        <div class="post-bottom">
                            <h3>Bài viết liên quan</h3>
                            <div class="row">
                                @foreach ($relateBlog as $key => $relate_blog)
                                @if ($key != 0)
                                <div class="news-item">
                                    <div class="thumbnail">
                                        <a href="/bai-viet/{{ $relate_blog->id }}-{{ $relate_blog->slug }}.html">
                                            <img
                                                data-src="{{ $relate_blog->image }}"
                                                alt="{{ $relate_blog->headline }}"
                                                class="limg" src="{{ $relate_blog->image }}">
                                        </a>
                                        <div class="caption">
                                            <a
                                                href="/bai-viet/{{ $relate_blog->id }}-{{ $relate_blog->slug }}.html">
                                                <h3>{{ $relate_blog->headline }}</h3>
                                            </a>
                                            <p>
                                                Ngày {{ $relate_blog->created_at->format('d-m-Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 col-xs-12 col-sm-push-1 new-right">
                    <div class="clearfix"></div>
                    <div class="wrap2 row">
                        <h3>Bài nổi bật</h3>
                        @foreach ($featuredBlog as $featured_blog)
                        <div class="col-sm-12 thumb">
                            <a href="/bai-viet/{{ $featured_blog->id }}-{{ $featured_blog->slug }}.html">
                                <img alt="{{ $featured_blog->headline }}"
                                    class="loaded"
                                    src="{{ $featured_blog->image }}">
                            </a>
                            <a href="/bai-viet/{{ $featured_blog->id }}-{{ $featured_blog->slug }}.html">
                                <h4>{{ $featured_blog->headline }}</h4>
                            </a>
                            <span>Ngày {{ $featured_blog->created_at->format('d-m-Y') }}</span>
                            <p>{!! $featured_blog->description !!}</p>
                            <a href="/bai-viet/{{ $featured_blog->id }}-{{ $featured_blog->slug }}.html">
                                Đọc tiếp
                            </a>
                        </div>
                        @endforeach
                    </div>
                    <div class="category-post row">
                        <h3>Cùng chuyên mục</h3>
                        @foreach ($category->blogs as $key => $blog_item)
                        @if ($key != 0)
                        <article>
                            <a href="/bai-viet/{{ $blog_item->id }}-{{ $blog_item->slug }}.html">
                                <img data-src="{{ $blog_item->image }}"
                                    alt="{{ $blog_item->headline }}" class="limg"
                                    src="{{ $blog_item->image }}">
                            </a>
                            <a href="/bai-viet/{{ $blog_item->id }}-{{ $blog_item->slug }}.html"
                                class="title">
                                <h4>{{ $blog_item->headline }}</h4>
                            </a>
                            <span>Ngày {{ $blog_item->created_at->format('d-m-Y') }}</span>
                        </article>
                        @endif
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