
@if (!empty($perks))
    <div class="pos-bottom row-content">
        <div class="block_banners banners_0 blocks_banner blocks0 block">
            <div id="block-24" class="block-intro-config block-banner block-banner-banner_footer" style="float:none;">
                <div class="container-flex">
                    @foreach ($perks as $perk)
                        <div class="item">
                            <a href="{{ $perk['link'] ?? 'javascript:void(0)' }}" class="d-block">
                                <img src="{{ asset($perk['icon'] ?? '') }}" alt="{{ $perk['title'] ?? '' }}"
                                    class="img-responsive">
                                <br>
                                <div>
                                    <p><strong>{{ $perk['title'] ?? '' }}</strong></p>
                                    <p>{{ $perk['desc'] ?? '' }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
