    @foreach ($products as $product)
    <div class="col-3 col-md-6">
        <div
            class="product p-x-12 p-y-12 txt-center bg-white radius-12 p-x-md-8 p-y-md-8 relative">
            <div class="product-image m-b-12 m-b-md-8">
                <a href="/{{ isset($menu->parent->slug) ? $menu->parent->slug : $menu->slug }}/{{ $product->id }}-{{ $product->slug }}.html">
                    <picture>
                        <img class="loaded"
                            src="{{ $product->avatar }}"
                            alt="{{ $product->name }}">
                    </picture>
                </a>
                <div class="product__label">
                    <div class="badge badge-xxs badge-primary circle">
                        {{ $product->pack->name }}
                    </div>
                </div>
            </div>
            <div class="product-info txt-left">
                <h3 class="m-b-8 m-b-md-4">
                    <a href="/{{ isset($menu->parent->slug) ? $menu->parent->slug : $menu->slug }}/{{ $product->id }}-{{ $product->slug }}.html"
                        class="product-detail__name truncate2 fs-p-16 txt-gray-700 hover-link fs-p-md-14">
                        {{ $product->name }}
                    </a>
                </h3>
                <div class="product-info__price txt-gray-700 fs-p-md-14 fs-p-16">
                    {!! \App\Helpers\Helper::price($product->price, $product->price_sale, $product->pack->name) !!}
                </div>
                <div class="product__label-cate m-t-8">
                    <a href="/{{ isset($menu->parent->slug) ? $menu->parent->slug : $menu->slug }}/{{ $product->menu->slug }}"
                        class="badge badge-xs badge-sub-gray cs-badge">{{ $product->menu->name }}</a>
                </div>
                <div class="product__meta m-t-8">
                    <div class="product__meta-list txt-gray-600">
                        <div class="product__meta-item">
                            <span>Thành phần</span>
                            <span>
                                @foreach ($product->ingredients as $key => $ingredient)
                                @if ($key < 3)
                                <strong class="f-w-500">{{ $ingredient->name }} {{ $key == 2 ? ", ..." : "," }}
                                </strong>
                                @endif
                                @endforeach
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach                                       
    