@extends('frontend.homepage.layout')
@section('content')

    <main id="main" class="row-content c-box_root main-content">
        <div class="container row-item">
            <div class="row">
                <div class="main-column row-content col-sm-12 col-xs-12">
                    @if (!empty($slides['banner-lien-he']) && is_array($slides['banner-lien-he']))
                        <div class="row-content pos_contents_top">
                            <div class="block_banners banners_0 blocks_banner b-banner_contact blocks0 block">
                                <div id="block-18" class="banner-full container-fuild block-banner block-banner-default float-none">
                                    <div id="banner-14" class="item">
                                        @foreach ($slides['banner-lien-he']['item'] as $key => $val)
                                            @if ($key > 0)
                                                @break
                                            @endif
                                            <a href="{{ $val['canonical'] ?? 'javascript:void(0)' }}"
                                                title="{{ $val['name'] }}">
                                                <img class="img-responsive" alt="{{ $val['name'] }}"
                                                    src="{{ $val['image'] }}">
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="c-box_contact">
                        <h1 class="c-title_module">Liên hệ</h1>
                        <h2 class="hide">liên hệ</h2>

                        <div class="main">
                            <div class="form-area row">

                                {{-- Cột thông tin liên hệ bên trái --}}
                                <div class="left col-md-4 c-list_contact">
                                    <div class="item">
                                        <h3 class="c-title">Customer care</h3>
                                        <p><strong>tel:</strong> {{ $system['contact_hotline'] ?? '1800 6650' }}</p>
                                        <p><strong>email:</strong> {{ $system['contact_email'] ?? 'cskh@sixdo.vn' }}</p>
                                    </div>
                                    <div class="item">
                                        <h3 class="c-title">RECRUITMENT</h3>
                                        <p><strong>tel:</strong> {{ $system['contact_hotline'] ?? '1800 6650' }}</p>
                                        <p><strong>email:</strong> hr@sixdo.vn</p>
                                    </div>
                                    <div class="item c-item_recruiment">
                                        <p>Để biết thêm thông tin tuyển dụng vui lòng nhấn vào:
                                            <a href="#" title="Tuyển dụng">
                                                Tuyển dụng
                                            </a>
                                        </p>
                                    </div>
                                </div>

                                {{-- Form liên hệ bên phải --}}
                                <div class="right col-md-8 c-box_form">
                                    @if (session('success'))
                                        <div class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul style="margin:0;padding-left:20px;">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <form action="{{ route('contact.store') }}" method="post" name="contactForm"
                                        id="contactForm">
                                        @csrf
                                        <div class="row c-group_form">
                                            <div class="input-box col-md-6">
                                                <input type="text" maxlength="255" name="contact_name" id="contact_name"
                                                    value="{{ old('contact_name') }}" class="form-control"
                                                    placeholder="Họ và tên">
                                            </div>
                                            <div class="input-box col-md-6">
                                                <input type="text" maxlength="255" name="contact_email"
                                                    id="contact_email" value="{{ old('contact_email') }}"
                                                    class="form-control" placeholder="Email">
                                            </div>
                                            <div class="input-box col-md-6">
                                                <input type="tel" maxlength="255" name="contact_phone"
                                                    id="contact_phone" value="{{ old('contact_phone') }}"
                                                    class="form-control" placeholder="Số điện thoại">
                                            </div>
                                            <div class="input-box col-md-6">
                                                <select class="select_box form-control" name="contact_to" id="contact_to">
                                                    <option value="">Gửi tới</option>
                                                    <option value="2"
                                                        {{ old('contact_to') == '2' ? 'selected' : '' }}>Customer care
                                                    </option>
                                                    <option value="1"
                                                        {{ old('contact_to') == '1' ? 'selected' : '' }}>RECRUITMENT
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="input-box box100">
                                            <input type="text" maxlength="255" class="form-control" placeholder="Tiêu đề"
                                                name="contact_title" id="contact_title" value="{{ old('contact_title') }}">
                                        </div>
                                        <div class="input-box box100">
                                            <textarea rows="4" cols="30" name="message" id="message" placeholder="Nội dung">{{ old('message') }}</textarea>
                                        </div>
                                        <div class="input-box box100 boxsubmit">
                                            <a href="javascript:void(0)" class="c-btn_submit" id="submitForm"
                                                title="gửi ngay">
                                                gửi ngay
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14"
                                                    viewBox="0 0 16 14">
                                                    <path d="M11.828,17.5V13.731H3V7.269h8.828V3.5L19,10.5Z"
                                                        transform="translate(-3 -3.5)" fill="#f6f3e4"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var submitBtn = document.getElementById('submitForm');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.getElementById('contactForm').submit();
                });
            }
        });
    </script>

@endsection
