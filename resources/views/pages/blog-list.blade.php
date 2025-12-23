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
                @if (isset($category->parent))
                <li class="active">
                    <a href="/bai-viet/{{ $category->parent->slug }}">{{ $category->parent->name }}</a>
                </li>
                <li class="active">
                    <a href="/bai-viet/{{ $category->parent->slug }}/{{ $category->slug }}">{{ $category->name }}</a>
                </li>
                @else
                <li class="active">
                    <a href="/bai-viet/{{ $category->slug }}">{{ $category->name }}</a>
                </li>
                @endif
            </ol>
        </div>
    </div>
    <div class="ss-chuyende-sub">
        <div class="container">
            <div class="row ">
                <div class="col-sm-15 col-xs-12 dm">
                    <div class="row">
                        <div class="col-xs-10" style="padding:0;">
                            <div class="title">
                                <h4>DANH MỤC BÀI VIẾT</h4>
                            </div>
                            <div class="item">
                                <ul>
                                    @foreach ($categories as $category_item)
                                    <li class="{{ ($category->slug == $category_item->slug ? " active" : "" )}}">
                                        <a>{{ $category_item->name }}</a>
                                        <ul>
                                            @foreach ($category_item->children as $category_children)
                                            <li class="{{ ($category->slug == $category_children->slug ? " active" : ""
                                                )}}">
                                                <a
                                                    href="/bai-viet/{{ $category_item->slug }}/{{ $category_children->slug }}">
                                                    {{ $category_children->name }}
                                                </a>
                                            </li>
                                            @endforeach
                                        </ul>
                                        <ul>
                                            <li>
                                                <a id="more" href="/bai-viet/{{ $category_item->slug }}">
                                                    <svg class="svg-inline--fa fa-caret-right fa-w-6" aria-hidden="true"
                                                        data-prefix="fas" data-icon="caret-right" role="img"
                                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 512"
                                                        data-fa-i2svg="">
                                                        <path fill="currentColor"
                                                            d="M0 384.662V127.338c0-17.818 21.543-26.741 34.142-14.142l128.662 128.662c7.81 7.81 7.81 20.474 0 28.284L34.142 398.804C21.543 411.404 0 402.48 0 384.662z">
                                                        </path>
                                                    </svg>
                                                    Xem tất cả
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-100 col-xs-12 sp">
                    <div class="row">
                        <h1>
                            {{ $category->name }}
                        </h1>
                        <div class="clearfix"></div>
                        <div class="menu-mobile" style="background: #fff;">
                            @if (isset($category->parent))
                            <ul>
                                @foreach ($category->parent->children as $item)
                                <li style="color:#626262;">
                                    <a href="/bai-viet/{{ $category->slug }}/{{ $item->slug }}">
                                        {{ $item->name }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                            @endif
                        </div>
                        <div class="chuyende-sub-news">
                            <div class="row row-border">
                                @foreach ($blogs as $blog)
                                <article class="t-news">
                                    <div class="img-hover">
                                        <div>
                                            <figure>
                                                <img alt="{{ $blog->headline }}" class="loaded"
                                                    src="{{ $blog->image }}">
                                            </figure>
                                        </div>
                                    </div>
                                    <a class="nw"
                                        href="/bai-viet/{{ (!empty($blog->category->parent)) ? $blog->category->parent->slug : "" }}/{{ $blog->category->slug }}">
                                        {{ $blog->category->name }}
                                    </a>
                                    <a href="/bai-viet/{{ $blog->id }}-{{ $blog->slug }}.html" class="title">
                                        <h2>{{ $blog->headline }}</h2>
                                    </a>
                                    <span class="date">Ngày {{ $blog->created_at->format('d-m-Y') }}</span>
                                    <p>{!! $blog->description !!}</p>
                                </article>
                                @endforeach
                                <div class="clearfix"></div>
                                <ul class="pagination">
                                    {{ $blogs->links("pagination::bootstrap-4") }}
                                </ul>
                                <div class="pagination2 row">
                                    {{ $blogs->links() }}
                                </div>
                            </div>
                        </div>

                        <div class="category-post row">
                            <h3>Danh mục bài viết</h3>
                            @foreach ($categories as $key => $category_item)
                            <div id="id{{ $key }}" class="category-item {{ ($category->slug == $category_item->slug ? "
                                active border" : "" )}}">
                                <div class="item">
                                    <img alt="{{ $category_item->name }}" class="loaded"
                                        src="{{ $category_item->image }}">
                                    <p class="name">
                                        <a href="/bai-viet/{{ $category_item->slug }}">
                                            {{ $category_item->name }}
                                        </a>
                                        <span data-tab="tab-{{ $key }}" data-parent="id{{ $key }}"
                                            class="glyphicon glyphicon-menu-right pull-right  rotated "></span>
                                    </p>
                                </div>
                            </div>
                            <div id="tab-{{ $key }}" class="item-sub {{ ($category->slug == $category_item->slug ? "
                                current" : "" )}}">
                                <ul>
                                    @foreach ($category_item->children as $category_children)
                                    <li class="{{ ($category->slug == $category_children->slug ? " active-item-child"
                                        : "" )}}">
                                        <a href="/bai-viet/{{ $category_item->slug }}/{{ $category_children->slug }}">
                                            {{ $category_children->name }}
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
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
@endsection