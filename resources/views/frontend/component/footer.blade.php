<footer class="container-fluid c-footer">
    <div class="container">
        <div class="row sitemap">
            <div class="col-sm-4 item item-mb-0">
                @if (isset($menu['footer-menu'][0]))
                    @php
                        $section1 = $menu['footer-menu'][0];
                        $sectionName1 = $section1['item']->languages->first()->pivot->name ?? 'SẢN PHẨM';
                    @endphp
                    <div class="c-title menu-bottom-collapse title-mb-10">
                        <span style="font-weight: 600;">{{ $sectionName1 }}</span>
                    </div>
                    <div class="c-info" id="demo">
                        <ul id="block-0" class="block-menu block-menu-default menu-mt-10">
                            @if (isset($section1['children']) && count($section1['children']))
                                @foreach ($section1['children'] as $child)
                                    @php
                                        $childName = $child['item']->languages->first()->pivot->name ?? '';
                                        $childUrl = write_url(
                                            $child['item']->languages->first()->pivot->canonical ?? '#',
                                        );
                                    @endphp
                                    <li class="menu-{{ $child['item']->id }}"><a href="{{ $childUrl }}"
                                            title="{{ $childName }}">{{ $childName }}</a></li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                @endif
            </div>

            <div class="col-sm-4 item">
                @if (isset($menu['footer-menu'][1]))
                    @php
                        $section2 = $menu['footer-menu'][1];
                    @endphp
                    <div class="c-info">
                        <ul id="block-1" class="block-menu block-menu-default menu-mt-10">
                            @if (isset($section2['children']) && count($section2['children']))
                                @foreach ($section2['children'] as $child)
                                    @php
                                        $childName = $child['item']->languages->first()->pivot->name ?? '';
                                        $childUrl = write_url(
                                            $child['item']->languages->first()->pivot->canonical ?? '#',
                                        );
                                    @endphp
                                    <li class="menu-{{ $child['item']->id }}"><a href="{{ $childUrl }}"
                                            title="{{ $childName }}">{{ $childName }}</a></li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                @endif
            </div>

            <div class="col-sm-4 item">
                <div class="c-info social-mb-20">
                    <a target="_blank" href="{{ $system['social_facebook'] ?? '' }}" title="Facebook" class="c-social">
                        <img src="{{ asset('frontend/resources/img/ic-fb.svg') }}" alt="Facebook"
                            class="img-responsive social-icon">
                    </a>
                    <a target="_blank" href="{{ $system['social_instagram'] ?? '' }}" title="Instagram"
                        class="c-social">
                        <img src="{{ asset('frontend/resources/img/ic-instagram.svg') }}" alt="Instagram"
                            class="img-responsive social-icon ml-5">
                    </a>
                    <a target="_blank" href="{{ $system['social_youtube'] ?? '' }}" title="Youtube" class="c-social">
                        <img src="{{ asset('frontend/resources/img/ic-yt.svg') }}" alt="Youtube"
                            class="img-responsive social-icon ml-5">
                    </a>
                    <a target="_blank" href="{{ $system['social_tiktok'] ?? '' }}" title="Tiktok" class="c-social">
                        <img src="{{ asset('frontend/resources/img/ic-tictok.svg') }}" alt="Tiktok"
                            class="img-responsive social-icon ml-5">
                    </a>
                    <a target="_blank" href="{{ $system['social_shopee'] ?? '' }}" title="shopee" class="c-social">
                        <img src="{{ asset('frontend/resources/img/ic-shopee.png') }}" alt="shopee"
                            class="img-responsive social-icon-shopee ml-5">
                    </a>
                    <a target="_blank" href="{{ $system['social_lazada'] ?? '' }}" title="lazada" class="c-social">
                        <img src="{{ asset('frontend/resources/img/ic-lazada.png') }}" alt="lazada"
                            class="img-responsive social-icon-lazada ml-5">
                    </a>
                </div>
                <a target="_blank" title="Thông báo bộ công thương" href="#">
                    <img width="90" src="{{ asset('frontend/resources/img/Thongbaobocongthuong.svg') }}"
                        alt="Thông báo bộ công thương">
                </a>
            </div>
        </div>
        <div class="copyright">
            <span>{{ $system['homepage_copyright'] ?? '©2020 Sixdo.vn' }}</span>
        </div>
    </div>
</footer>
