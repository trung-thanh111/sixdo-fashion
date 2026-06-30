@extends('frontend.homepage.layout')

@section('content')
    <main id="main" class="row-content c-box_root main-content">
        <div class="container row-item">
            <div class="row">
                <div class="main-column row-content col-sm-12 col-xs-12">

                    @if (!empty($slides['banner-page']['item']))
                        <div class="row-content pos_contents_top">
                            <div class="block_banners banners_0 blocks_banner blocks0 block">
                                <div id="block-21" class="block-banner block-banner-products" style="float:none;">
                                    <div class="row-">
                                        @foreach ($slides['banner-page']['item'] as $val)
                                            <div id="banner-76" class="banner_products col-lg-12 col-md-12"
                                                style="margin-bottom: 20px;">
                                                <div class="img">
                                                    <a class="thumb"
                                                        href="{{ $val['canonical'] ?? 'javascript:void(0)' }}">
                                                        <img class="img-responsive"
                                                            alt="{{ $val['alt'] ?? ($val['name'] ?? 'Banner SP') }}"
                                                            src="{{ asset($val['image']) }}">
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif


                    <div class="c-box_products">
                        <div class="main_products" style="display: block;">
                            <div class="list" style="padding-left: 0 !important; width: 100%;">
                                <div class="c-box_head">
                                    <h2 class="c-title_block">
                                        {{ $productCatalogue->name }}
                                    </h2>
                                </div>

                                <div class="row pro-box-list c-box_list">
                                    @if (!is_null($products) && count($products))
                                        @foreach ($products as $product)
                                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 c-item">
                                                @include('frontend.component.product_item', [
                                                    'product' => $product,
                                                ])
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <div class="uk-flex uk-flex-center mt20">
                                    @include('frontend.component.pagination-2', ['model' => $products])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="clearfix"></div>
    @include('frontend.component.footer_perks')
@endsection
