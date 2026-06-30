<header>
    <div class="header header_home">
        <div class="container">
            <div class="main_header">
                <div class="logo">
                    <a href="." title="logo">
                        <img src="{{ isset($system['homepage_logo']) ? asset($system['homepage_logo']) : asset('frontend/resources/img/logo.svg') }}"
                            alt="logo" class="img-responsive c-img_logo">
                    </a>
                </div>
                <div class="menu_header">
                    <div class="menu_login">
                        <div class="c-lang c-item_child search_ c-box_search hidden-sm hidden-xs"
                            style="text-transform: unset;">
                            <a href="javascript:void(0)" title="Tìm kiếm" class="c-call_search" id="toggle_search_btn">
                                <i class="fa fa-search"></i>
                                <span class="hidden-sm hidden-xs">Tìm kiếm</span>
                            </a>

                            <div class="search-box" id="search_box_container">
                                <form id="form_search" class="form_search" name="form_search" method="get"
                                    action="{{ write_url('tim-kiem') }}">
                                    <input class="form-control input_search" type="text" id="keyword"
                                        name="keyword" placeholder="Gõ từ khóa tìm kiếm">
                                    <button type="submit" class="bt-search-main" id="bt-search"
                                        style="background: none; border: none; padding: 0;">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <a class="c-lang hidden-xs hidden-sm active" href="." title="VN">
                            VN
                        </a>
                        <a class="c-lang hidden-xs hidden-sm" href="." title="EN" target="_blank">
                            EN
                        </a>

                        <div class="sb-toggle hidden-lg hidden-md sb-home" id="call_menu">
                            <i class="fa fa-bars"></i>
                        </div>
                    </div>

                    <div id="cssmenu" class="c-main_menu hidden-xs hidden-sm">
                        <ul class="nav navbar-nav main-menu">
                            @if (isset($menu['main-menu_array']) && count($menu['main-menu_array']))
                                @foreach ($menu['main-menu_array'] as $key => $val)
                                    @php
                                        $name = $val['item']->languages->first()->pivot->name ?? '';
                                        $canonical = write_url(
                                            $val['item']->languages->first()->pivot->canonical ?? '#',
                                        );
                                        $isFirst = $loop->first ? 'first-item' : '';
                                        $isLast = $loop->last ? 'last-item' : '';
                                    @endphp
                                    <li class="level0 {{ $isFirst }} {{ $isLast }} menu-item dropdown">
                                        <a href="{{ $canonical }}" title="{{ $name }}"
                                            target="_self">{{ $name }}</a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="c-box_mmenu hidden-lg hidden-md" id="mobile_menu_container">
    <div class="c-box_mwrapper">
        <div class="c-btn_close--menu" id="close_menu_btn">
            <img src="{{ asset('frontend/resources/img/icon-close.png') }}" alt="close">
        </div>
        <div class="c-box_msearch">
            <a href="." title="Sixdo logo" style="margin-bottom: 20px; display: inline-block;">
                <img src="{{ isset($system['homepage_logo']) ? asset($system['homepage_logo']) : asset('frontend/resources/img/logo.svg') }}"
                    alt="logo" class="img-responsive">
            </a>
            <div class="search-box">
                <form id="form_msearch" class="form_search" name="form_search" method="get"
                    action="{{ write_url('tim-kiem') }}">
                    <div style="position: relative">
                        <svg style="position: absolute; left: 5px; top: 10px" xmlns="http://www.w3.org/2000/svg"
                            width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path
                                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z">
                            </path>
                        </svg>
                        <input class="form-control input_search" type="text" id="mkeyword" name="keyword"
                            placeholder="Gõ từ khóa tìm kiếm">
                    </div>
                    <a class="bt-search-main hidden-xs" id="bt-search-mobile"
                        onclick="document.getElementById('form_msearch').submit();">
                        <img src="{{ asset('frontend/resources/img/icon-s.png') }}" alt="icon">
                    </a>
                </form>
            </div>
        </div>
        <ul class="c-menu_mobile row-item">
            @if (isset($menu['main-menu_array']) && count($menu['main-menu_array']))
                @foreach ($menu['main-menu_array'] as $key => $val)
                    @php
                        $name = $val['item']->languages->first()->pivot->name ?? '';
                        $canonical = write_url($val['item']->languages->first()->pivot->canonical ?? '#');
                        $isFirst = $loop->first ? 'first-item' : '';
                        $isLast = $loop->last ? 'last-item' : '';
                    @endphp
                    <li class="level0 {{ $isFirst }} {{ $isLast }} c-has_parent menu-item dropdown">
                        <div class="c-sub sub-{{ $loop->iteration }}"><a class="c-item_name"
                                href="{{ $canonical }}" title="{{ $name }}">{{ $name }}</a></div>
                    </li>
                @endforeach
            @endif
        </ul>
        <div class="c-box_maccount">
            <a href="tel:{{ str_replace(' ', '', $system['contact_hotline'] ?? '18006650') }}" class="c-account">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-telephone" viewBox="0 0 16 16">
                    <path
                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z">
                    </path>
                </svg>
                Liên hệ: {{ $system['contact_hotline'] ?? '1800 6650' }}
            </a>
            <a href="mailto:{{ $system['contact_email'] ?? 'cskh@sixdo.vn' }}" class="c-account">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-envelope" viewBox="0 0 16 16">
                    <path
                        d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z">
                    </path>
                </svg>
                Email: {{ $system['contact_email'] ?? 'cskh@sixdo.vn' }}
            </a>
            <a href="https://sixdo.vn/dang-nhap" title="Đăng nhập" class="c-account c-btn c-btn_call--login">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-person" viewBox="0 0 16 16">
                    <path
                        d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4Zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10Z">
                    </path>
                </svg>
                Đăng nhập
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleSearchBtn = document.getElementById('toggle_search_btn');
        const searchBoxContainer = document.getElementById('search_box_container');

        if (toggleSearchBtn && searchBoxContainer) {
            toggleSearchBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                searchBoxContainer.classList.toggle('active');
            });

            document.addEventListener('click', function(e) {
                if (!searchBoxContainer.contains(e.target) && !toggleSearchBtn.contains(e.target)) {
                    searchBoxContainer.classList.remove('active');
                }
            });
        }

        const callMenuBtn = document.getElementById('call_menu');
        const closeMenuBtn = document.getElementById('close_menu_btn');
        const mobileMenuContainer = document.getElementById('mobile_menu_container');

        if (callMenuBtn && mobileMenuContainer) {
            callMenuBtn.addEventListener('click', function() {
                mobileMenuContainer.classList.add('active');
            });
        }

        if (closeMenuBtn && mobileMenuContainer) {
            closeMenuBtn.addEventListener('click', function() {
                mobileMenuContainer.classList.remove('active');
            });
        }
    });
</script>
