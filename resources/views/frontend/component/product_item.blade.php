@php
    $title = $product->languages->first()->pivot->name ?? ($product->name ?? '');
    $canonical = write_url($product->languages->first()->pivot->canonical ?? '');

    $albumSource = is_array($product->album) ? $product->album : json_decode($product->album ?? '[]', true);
    $images = array_values(array_filter(is_array($albumSource) ? $albumSource : []));
    if (empty($images) && !empty($product->image)) {
        $images = [$product->image];
    }

    $image1 = $images[0] ?? 'frontend/resources/img/no-image.png';
    $image2 = $images[1] ?? $image1;

    $price = $product->price ?? 0;
    $oldPrice = round($price / 0.7, -3);
@endphp

<a href="{{ $canonical }}" title="{{ $title }}" class="c-image" style="position: relative; display: block;">
    <img src="{{ asset($image1) }}" alt="{{ $title }}" class="img-fluid img-first">
    <img src="{{ asset($image2) }}" alt="Sixdo {{ $title }}" class="img-fluid img-sec">
    @if ($oldPrice > $price)
        <div class="flash-sale-badge" style="position: absolute; top: 12px; right: 12px; background: #8B0000; color: #fff; padding: 4px 10px; font-size: 11px; font-weight: bold; text-transform: uppercase; border-radius: 2px; z-index: 5; font-family: sans-serif; letter-spacing: 0.5px;">
            Flash Sale
        </div>
    @endif
</a>
<div class="price">
    <p class="c-price">
        <span class="c-real_price">{{ number_format($price, 0, ',', '.') }}đ</span>
        @if ($oldPrice > $price)
            <span class="c-old_price"><del>{{ number_format($oldPrice, 0, ',', '.') }}đ</del></span>
        @endif
    </p>
    <a class="c-btn_like c-like{{ $product->id ?? '' }}" href="javascript:void(0);" title="Yêu thích"
        data-id="{{ $product->id ?? '' }}">
        <i class="fa fa-heart-o"></i>
        <i class="fa fa-heart"></i>
    </a>
</div>
<h3 class="c-name" style="margin-top: 8px;">
    <a href="{{ $canonical }}" title="{{ $title }}" class="name" style="text-decoration: none;">
        {{ $title }}
    </a>
</h3>
