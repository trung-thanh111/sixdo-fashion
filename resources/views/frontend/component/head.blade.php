<base href="{{ config('app.url') }}" />
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0,maximum-scale=1,user-scalable=0">
<meta name="robots" content="index,follow" />
<meta name="author" content="{{ $system['homepage_company'] ?? 'SIXDO' }}" />
<meta name="copyright" content="{{ $system['homepage_company'] ?? 'SIXDO' }}" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta http-equiv="refresh" content="1800" />
<link rel="icon" href="{{ $system['homepage_favicon'] ?? '' }}" type="image/png" sizes="30x30">

<title>{{ $seo['meta_title'] ?? '' }}</title>
<meta name="description" content="{{ $seo['meta_description'] ?? '' }}" />
<meta name="keyword" content="{{ $seo['meta_keyword'] ?? '' }}" />
<link rel="canonical" href="{{ $seo['canonical'] ?? '' }}" />
<meta property="og:locale" content="vi_VN" />
<meta property="og:title" content="{{ $seo['meta_title'] ?? '' }}" />
<meta property="og:type" content="website" />
<meta property="og:image" content="{{ $seo['meta_image'] ?? '' }}" />
<meta property="og:url" content="{{ $seo['canonical'] ?? '' }}" />
<meta property="og:description" content="{{ $seo['meta_description'] ?? '' }}" />
<meta property="og:site_name" content="" />
<meta property="fb:admins" content="" />
<meta property="fb:app_id" content="" />
<meta name="twitter:card" content="summary" />
<meta name="twitter:title" content="{{ $seo['meta_title'] ?? '' }}" />
<meta name="twitter:description" content="{{ $seo['meta_description'] ?? '' }}" />
<meta name="twitter:image" content="{{ $seo['meta_image'] ?? '' }}" />

<!-- Fonts & Icon CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

<link rel="stylesheet" type="text/css" href="{{ asset('frontend/resources/css/default.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('frontend/resources/css/megamenu.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('frontend/resources/css/shopcart.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('frontend/resources/css/owl.carousel.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('frontend/resources/css/owl.theme.default.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('frontend/resources/css/style.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('frontend/resources/css/home.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('frontend/resources/css/popup.css') }}">

<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
<script src="{{ asset('vendor/frontend/library/js/jquery.js') }}"></script>
