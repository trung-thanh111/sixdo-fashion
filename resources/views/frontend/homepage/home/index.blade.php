@extends('frontend.homepage.layout')
@section('content')

    @if (!empty($slides['main-slide']['item']))
        <div class="swiper-container home-banner-swiper" style="width: 100%; overflow: hidden; position: relative;">
            <div class="swiper-wrapper">
                @foreach ($slides['main-slide']['item'] as $val)
                    <div class="swiper-slide">
                        <a href="{{ $val['canonical'] ?? '#' }}">
                            <picture>
                                @if (!empty($val['description']))
                                    <source media="(max-width: 768px)" srcset="{{ asset($val['description']) }}">
                                @endif
                                <img src="{{ asset($val['image']) }}" alt="{{ $val['alt'] ?? ($val['name'] ?? '') }}"
                                    style="width: 100%; height: auto; display: block;">
                            </picture>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="swiper-pagination"></div>

        </div>
    @endif

    @if (isset($widgets['product-home']))
        <div class="block_products products_2 blocks_products blocks2 block" style="padding: 40px 0;">
            <div class="container">
                <div class="block-heading">
                    <a href="#" class="heading" style="text-decoration: none; color: #212121;">
                        {{ $widgets['product-home']->name }}
                    </a>
                </div>

                <div class="block-content">
                    <div class="row pro-box-list box-home">
                        @if (!empty($widgets['product-home']->object) && count($widgets['product-home']->object))
                            @foreach ($widgets['product-home']->object as $product)
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6 c-item">
                                    @include('frontend.component.product_item', ['product' => $product])
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <a href="#" class="show-more">Xem thêm</a>
            </div>
        </div>
    @endif

    @if (isset($widgets['instagram']) && !empty($widgets['instagram']->object))
        <div class="block_banners banners_3 blocks_banner blocks3 block" style="padding: 20px 0;">
            <div class="container">
                <div class="block-border-top">
                    <div class="block-heading" style="text-align: left; padding: 0 0 20px;">
                        <p class="heading" style="margin: 0;">
                            {{ $widgets['instagram']->name }} <span
                                style="font-weight: 400; font-size: 14px; text-transform: none; color: #666; display: block; margin-top: 5px;">@sixdo.vn</span>
                        </p>
                    </div>
                    <div class="row row-insta">
                        @foreach ($widgets['instagram']->object as $cat)
                            @if (isset($cat->galleries) && count($cat->galleries))
                                @foreach ($cat->galleries as $gallery)
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6 col-item">
                                        <a href="https://www.instagram.com/sixdovn/"
                                            title="{{ $gallery->languages->first()->pivot->name ?? 'Instagram' }}"
                                            target="_blank">
                                            <img src="{{ asset($gallery->image) }}"
                                                alt="{{ $gallery->languages->first()->pivot->name ?? 'Instagram' }}"
                                                class="img-responsive">
                                        </a>
                                    </div>
                                @endforeach
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    @include('frontend.component.footer_perks')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper('.home-banner-swiper', {
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
            });
        });
    </script>
@endsection
