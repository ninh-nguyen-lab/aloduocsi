@foreach($products->chunk(5) as $object_key => $object_chunk)
<div class="row row-cols-5 reset-row list{{$object_key + 1}}">
    @foreach ($object_chunk as $product)
    <div class="{{ $class_col }} col" style="">
        <div class="product border-default hover-product transition bg-white radius-12"
            entities="">
            <a href="/{{ $product->menu->slug }}/{{ $product->id }}-{{ $product->slug }}.html"
                class="p-x-12 p-y-12 m-b-16 p-x-md-0 p-y-md-8 m-b-md-0">
                <div class="product-image txt-center m-b-12 m-b-md-8">
                    <picture>
                        <img data-src="{{ $product->avatar }}"
                            alt="{{ $product->name }}"
                            class="limg"
                            src="{{ $product->avatar }}">
                    </picture>
                    <div class="product__label">
                        <div class="badge badge-xxs badge-primary circle">
                            {{ $product->pack->name }}
                        </div>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-name truncate2 fs-p-16 txt-gray-700 hover-link fs-p-md-14 f-w-400 m-b-8 m-b-md-4"
                        data-id="00017891">
                        {{ $product->name }}
                    </h3>
                    <div class="product-info__price txt-gray-700 fs-p-md-14 fs-p-16">
                        {!! \App\Helpers\Helper::price($product->price, $product->price_sale, $product->pack->name) !!}
                    </div>
                </div>
            </a>
        </div>
    </div>
    @endforeach
</div>
@endforeach