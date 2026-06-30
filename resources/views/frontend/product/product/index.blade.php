@php
    $prd_title = $product->languages->first()->pivot->name;
    $prd_code = $product->code;
    $prd_description = $product->languages->first()->pivot->description ?? '';
    $prd_content = $product->languages->first()->pivot->content ?? '';

    $albumSource = is_array($product->album) ? $product->album : json_decode($product->album ?? '[]', true);
    $list_image = array_values(array_filter(is_array($albumSource) ? $albumSource : []));

    if (!empty($product->image)) {
        array_unshift($list_image, $product->image);
    }
    $list_image = array_values(array_unique($list_image));

    $price = $product->price;
    $oldPrice = round($price / 0.7, -3);
@endphp

@extends('frontend.homepage.layout')

@section('content')



    <main id="main" class="row-content c-box_root main-content">
        <div class="container row-item">
            <div class="c-box_product">

                {{-- Breadcrumbs --}}
                <nav class="location-page" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a title="Trang chủ" rel="nofollow" href="/">Trang chủ</a>
                        </li>
                        @if (!is_null($breadcrumb))
                            @foreach ($breadcrumb as $key => $val)
                                @php
                                    $name = $val->languages->first()->pivot->name;
                                    $canonical = write_url($val->languages->first()->pivot->canonical, true, true);
                                @endphp
                                <li class="breadcrumb-item">
                                    <a href="{{ $canonical }}" title="{{ $name }}">{{ $name }}</a>
                                </li>
                            @endforeach
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">
                            <a title="{{ $prd_title }}">{{ $prd_title }}</a>
                        </li>
                    </ol>
                </nav>

                <div class="row c-row_head">
                    <h1 class="hide">{{ $prd_title }}</h1>

                    {{-- Left Column: Product Images --}}
                    <div class="col-md-6 img-product my-gallery" id="col-img">
                        <div class="c-box_all--images">
                            <ul id="vertical">
                                @foreach ($list_image as $key => $image)
                                    <li class="c-item img-watch33" data-thumb="{{ asset($image) }}">
                                        <a id="Zoomer-{{ $key }}" class="MagicZoomPlus"
                                            href="{{ asset($image) }}"
                                            data-options="zoomPosition: inner; zoomWidth:450px; zoomHeight:450px; rightClick: true; hint: on; zoomCaption: off; expand: true;">
                                            <img class="img-fluid" src="{{ asset($image) }}" alt="{{ $prd_title }}"
                                                style="max-width: 500px; max-height: 750px; width: 100%; object-fit: contain;">
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Right Column: Product Info --}}
                    <div class="col-md-6 body-product" id="product-detail">
                        <h1 class="c-title_module">{{ $prd_title }}</h1>
                        <div class="c-code">Mã sản phẩm: {{ $prd_code }}</div>

                        <div class="price-product">
                            <span class="price-no-discount">{{ number_format($price, 0, ',', '.') }}đ</span>
                            @if ($oldPrice > $price)
                                <span class="price_old"><del>{{ number_format($oldPrice, 0, ',', '.') }}đ</del></span>
                            @endif
                        </div>

                        {{-- Quantity & Buy --}}
                        <div class="buy">
                            <div class="toggle-quantity">
                                <button id="decrement" type="button">
                                    <i class="fa fa-minus"></i>
                                </button>
                                <input id="quantity" type="text" value="1" readonly>
                                <button id="increment" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>

                            <a data-id="{{ $product->id }}" class="c-btn btn-add_cart add-cart detail-add-cart"
                                title="Thêm vào giỏ hàng" href="javascript:void(0)"
                                onclick="addToCart({{ $product->id }})">
                                Thêm vào giỏ hàng
                            </a>
                        </div>

                        {{-- Accordions --}}
                        <div class="accordion-container" style="margin-top: 40px; border-top: 1px solid #e3ddbb;">

                            {{-- Product Detail Accordion --}}
                            <div class="c-box_detail">
                                <a href="javascript:void(0)" onclick="toggleAccordion('product_detail_content', this)"
                                    class="c-call_detail--box collapsed">
                                    Chi tiết sản phẩm
                                    <i class="fa fa-plus"></i>
                                </a>
                                <div id="product_detail_content" class="c-content_detail" style="display: none;">
                                    @if (!empty(trim(strip_tags($prd_description . $prd_content))))
                                        {!! $prd_description !!}
                                        {!! $prd_content !!}
                                    @else
                                        <p>Đang cập nhật</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Care Instructions Accordion --}}
                            <div class="c-box_detail">
                                <a href="javascript:void(0)" onclick="toggleAccordion('care_instructions_content', this)"
                                    class="c-call_detail--box collapsed">
                                    Hướng dẫn bảo quản
                                    <i class="fa fa-plus"></i>
                                </a>
                                <div id="care_instructions_content" class="c-content_detail" style="display: none;">
                                    <p>• Không giặt tẩy bằng các chất tẩy rửa mạnh, không ngâm nước quá lâu.</p>
                                    <p>• Việc giặt tẩy quá mạnh hoặc ngâm nước quá lâu có thể làm giảm độ co giãn
                                        của
                                        vải, gây ra sự biến dạng và làm hỏng sản phẩm. Do đó, hãy sử dụng các chất
                                        tẩy
                                        rửa nhẹ nhàng và giặt nhanh chóng để tránh hư hỏng.</p>
                                    <p>• Không nên ngâm và giặt chung với sản phẩm khác để tránh phai màu.</p>
                                    <p>• Nên phơi quần áo trong bóng mát, không nên phơi dưới ánh nắng gắt quá lâu
                                        tránh
                                        mất màu, giòn và rút sợi vải.</p>
                                    <p>• Ủi sản phẩm ở nhiệt độ vừa phải để giữ nếp và độ bền của vải.</p>
                                </div>
                            </div>

                            {{-- Policies Accordion --}}
                            <div class="c-box_detail">
                                <a href="javascript:void(0)" onclick="toggleAccordion('policy_content', this)"
                                    class="c-call_detail--box collapsed">
                                    Chính sách giao hàng và đổi trả
                                    <i class="fa fa-plus"></i>
                                </a>
                                <div id="policy_content" class="c-content_detail" style="display: none;">
                                    <p><strong>❗️ CHÍNH SÁCH ĐỔI TRẢ HÀNG</strong></p>
                                    <p>- SIXDO Không hỗ trợ trả hàng hoàn tiền trong mọi trường hợp.</p>
                                    <p>- Hỗ trợ đổi hàng trong vòng 06 ngày tính từ ngày nhận được hàng đối với các
                                        sản
                                        phẩm nguyên giá hoặc giảm dưới 50%.</p>
                                    <p>- Sản phẩm đổi phải còn nguyên nhãn mác, mã vạch, chưa qua sử dụng hay giặt
                                        ủi.</p>
                                    <p>- Vui lòng quay video quá trình khui mở đơn hàng để được hỗ trợ tốt nhất khi
                                        xảy
                                        ra khiếu nại.</p>
                                </div>
                            </div>

                        </div>

                        {{-- Contact Info --}}
                        <div class="contact_pro">
                            <a href="tel:18006650">
                                <i class="fa fa-phone"></i> Hotline
                            </a>
                            <a href="#" target="_blank">
                                <i class="fa fa-comments"></i> Chat online
                            </a>
                        </div>

                    </div>
                </div>

                {{-- Related Products --}}
                @if (!is_null($productRelated) && count($productRelated))
                    <div class="container-fluid list-product-same list-product-viewed" style="margin-top: 60px;">
                        <div class="header-product"
                            style="border-bottom: 1px solid #333; padding-bottom: 10px; margin-bottom: 30px;">
                            <h2 style="font-size: 22px; font-weight: bold; text-transform: uppercase; margin: 0;">
                                Sản phẩm tương tự</h2>
                        </div>
                        <div class="row pro-box-list box-home">
                            @foreach ($productRelated as $related)
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 c-item" style="margin-bottom: 30px;">
                                    @include('frontend.component.product_item', [
                                        'product' => $related,
                                    ])
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </main>

    <div class="clearfix"></div>
    @include('frontend.component.footer_perks')

    <script>
        $(document).ready(function() {
            // Initialize horizontal lightslider
            $('#vertical').lightSlider({
                gallery: true,
                item: 1,
                vertical: false,
                thumbItem: 8,
                thumbMargin: 10,
                slideMargin: 0
            });

            // Initialize MagicZoomPlus options
            if (typeof MagicZoom !== 'undefined') {
                MagicZoom.options = {
                    zoomPosition: 'inner',
                    zoomWidth: '450px',
                    zoomHeight: '450px',
                    rightClick: true,
                    hint: 'on',
                    zoomCaption: 'off',
                    expand: true
                };
            }

            // Quantity adjust handlers
            $('#decrement').on('click', function() {
                let input = $('#quantity');
                let val = parseInt(input.val()) || 1;
                if (val > 1) {
                    input.val(val - 1);
                }
            });

            $('#increment').on('click', function() {
                let input = $('#quantity');
                let val = parseInt(input.val()) || 1;
                input.val(val + 1);
            });
        });

        function toggleAccordion(id, anchor) {
            let content = document.getElementById(id);
            let icon = anchor.querySelector('i');

            if (content.style.display === 'none' || !content.style.display) {
                content.style.display = 'block';
                icon.className = 'fa fa-minus';
                anchor.classList.remove('collapsed');
            } else {
                content.style.display = 'none';
                icon.className = 'fa fa-plus';
                anchor.classList.add('collapsed');
            }
        }

        // function addToCart(productId) {
        //     let qty = document.getElementById('quantity').value;
        //     $.ajax({
        //         url: '#',
        //         method: 'POST',
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             id: productId,
        //             quantity: qty
        //         },
        //         success: function(response) {
        //             if (response.status === 'success' || response.code === 0) {
        //                 alert('Đã thêm sản phẩm vào giỏ hàng thành công!');
        //                 if (response.cartCount !== undefined) {
        //                     $('.cart-quantity').text(response.cartCount);
        //                 }
        //             } else {
        //                 alert(response.message || 'Có lỗi xảy ra khi thêm vào giỏ hàng.');
        //             }
        //         },
        //         error: function() {
        //             alert('Có lỗi xảy ra, vui lòng thử lại.');
        //         }
        //     });
        // }
    </script>
@endsection
