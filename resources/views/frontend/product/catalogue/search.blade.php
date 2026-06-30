@extends('frontend.homepage.layout')

@section('content')
<div class="product-search-wrapper" style="padding: 50px 0; background: #fff;">
    <div class="container">
        <div class="search-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="search-title" style="font-size: 24px; font-weight: 300; text-transform: uppercase; color: #111; letter-spacing: 1px; margin-bottom: 10px;">
                Tìm kiếm sản phẩm
            </h1>
            <p class="search-subtitle" style="font-size: 14px; color: #666; margin: 0;">
                {{ !empty(request('keyword')) ? 'Kết quả tìm kiếm cho từ khóa: "' . request('keyword') . '"' : 'Vui lòng nhập từ khóa để tìm kiếm.' }}
            </p>
        </div>

        @if(!is_null($products) && count($products))
            <div class="row pro-box-list">
                @foreach ($products as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6 c-item" style="margin-bottom: 30px;">
                        @include('frontend.component.product_item', ['product' => $product])
                    </div>
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="search-pagination-wrapper" style="text-align: center; margin-top: 40px; display: flex; justify-content: center;">
                    {!! $products->links('pagination::bootstrap-4') !!}
                </div>
            @endif
        @else
            <div class="no-search-results" style="text-align: center; padding: 60px 0; border-top: 1px solid #eee;">
                <p style="font-size: 16px; color: #888;">Không tìm thấy sản phẩm nào phù hợp với từ khóa của bạn.</p>
            </div>
        @endif
    </div>
</div>
@endsection
