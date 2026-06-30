@extends('frontend.homepage.layout')

@section('content')
    <main id="main" class="row-content c-box_root main-content">
        <div class="container row-item">
            <div class="c-box_news">
                <h1 class="c-title_module hidden-lg hidden-md">
                    {{ $postCatalogue->languages->first()->pivot->name ?? $postCatalogue->name }}</h1>

                @if ($postCatalogue->parent_id == 0)
                    {{-- Root Catalogue: Show hot/recent news section and subcategories --}}
                    <section class="body-news">
                        <h2>Tin mới</h2>
                        @if (count($posts) > 0)
                            <div class="c-list_news hot row">
                                {{-- Left Column: 1 main large post --}}
                                @php
                                    $leftPost = $posts->first();
                                    $leftTitle = $leftPost->languages->first()->pivot->name ?? '';
                                    $leftHref = write_url($leftPost->languages->first()->pivot->canonical ?? '');
                                    $leftImage = asset($leftPost->image);
                                    $leftTime = $leftPost->created_at ? $leftPost->created_at->format('H:i d/m/Y') : '';
                                @endphp
                                <div class="col-md-6 left">
                                    <a class="c-image" href="{{ $leftHref }}" title="{{ $leftTitle }}">
                                        <img src="{{ $leftImage }}" class="img-responsive" alt="{{ $leftTitle }}">
                                    </a>
                                    <h3 class="c-name">
                                        <a class="c-title" href="{{ $leftHref }}" title="{{ $leftTitle }}">
                                            {{ $leftTitle }}
                                        </a>
                                    </h3>
                                    <p class="c-time">{{ $leftTime }}</p>
                                </div>

                                {{-- Right Column: 4 smaller posts --}}
                                <div class="col-md-6 right">
                                    <div class="row">
                                        @foreach ($posts->slice(1, 4) as $key => $rightPost)
                                            @php
                                                $rightTitle = $rightPost->languages->first()->pivot->name ?? '';
                                                $rightHref = write_url(
                                                    $rightPost->languages->first()->pivot->canonical ?? '',
                                                );
                                                $rightImage = asset($rightPost->image);
                                                $rightTime = $rightPost->created_at
                                                    ? $rightPost->created_at->format('H:i d/m/Y')
                                                    : '';
                                            @endphp
                                            <div class="col-md-6 c-item">
                                                <a class="c-image" href="{{ $rightHref }}" title="{{ $rightTitle }}">
                                                    <img src="{{ $rightImage }}" class="img-responsive"
                                                        alt="{{ $rightTitle }}">
                                                </a>
                                                <h3 class="c-name">
                                                    <a class="c-title" href="{{ $rightHref }}"
                                                        title="{{ $rightTitle }}">
                                                        {{ $rightTitle }}
                                                    </a>
                                                </h3>
                                                <p class="c-time">{{ $rightTime }}</p>
                                            </div>
                                            @if (($key + 1) % 2 == 0)
                                                <div class="clearfix"></div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Loop subcategories --}}
                        @if (isset($postCatalogue->children) && count($postCatalogue->children) > 0)
                            @foreach ($postCatalogue->children as $child)
                                @php
                                    $childName = $child->languages->first()->pivot->name ?? $child->name;
                                    $childHref = write_url($child->languages->first()->pivot->canonical ?? '');
                                    // Get latest 3 posts for this child category
                                    $childPosts = $child
                                        ->posts()
                                        ->where('publish', 2)
                                        ->orderBy('order', 'desc')
                                        ->orderBy('id', 'desc')
                                        ->limit(3)
                                        ->get();
                                @endphp
                                @if (count($childPosts) > 0)
                                    <h2><a href="{{ $childHref }}">{{ $childName }}</a></h2>
                                    <div class="c-list_news row">
                                        @foreach ($childPosts as $childPost)
                                            @php
                                                $postTitle = $childPost->languages->first()->pivot->name ?? '';
                                                $postHref = write_url(
                                                    $childPost->languages->first()->pivot->canonical ?? '',
                                                );
                                                $postImage = asset($childPost->image);
                                                $postTime = $childPost->created_at
                                                    ? $childPost->created_at->format('H:i d/m/Y')
                                                    : '';
                                            @endphp
                                            <div class="col-md-4 c-item">
                                                <a class="c-image" href="{{ $postHref }}" title="{{ $postTitle }}">
                                                    <img src="{{ $postImage }}" class="img-responsive"
                                                        alt="{{ $postTitle }}">
                                                </a>
                                                <h3 class="c-name">
                                                    <a class="c-title" href="{{ $postHref }}"
                                                        title="{{ $postTitle }}">
                                                        {{ $postTitle }}
                                                    </a>
                                                </h3>
                                                <p class="c-time">{{ $postTime }}</p>
                                            </div>
                                        @endforeach
                                        <div class="clearfix"></div>
                                        <div class="more">
                                            <a href="{{ $childHref }}">Xem thêm</a>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </section>
                @else
                    {{-- Sub-Catalogue specific list page --}}
                    <section class="body-news">
                        <h2>{{ $postCatalogue->languages->first()->pivot->name ?? $postCatalogue->name }}</h2>
                        <div class="c-list_news row">
                            @foreach ($posts as $post)
                                @php
                                    $postTitle = $post->languages->first()->pivot->name ?? '';
                                    $postHref = write_url($post->languages->first()->pivot->canonical ?? '');
                                    $postImage = asset($post->image);
                                    $postTime = $post->created_at ? $post->created_at->format('H:i d/m/Y') : '';
                                @endphp
                                <div class="col-md-4 c-item" style="margin-bottom: 40px;">
                                    <a class="c-image" href="{{ $postHref }}" title="{{ $postTitle }}">
                                        <img src="{{ $postImage }}" class="img-responsive" alt="{{ $postTitle }}">
                                    </a>
                                    <h3 class="c-name">
                                        <a class="c-title" href="{{ $postHref }}" title="{{ $postTitle }}">
                                            {{ $postTitle }}
                                        </a>
                                    </h3>
                                    <p class="c-time">{{ $postTime }}</p>
                                </div>
                            @endforeach
                            <div class="clearfix"></div>
                            <div class="pagination-wrapper" style="text-align: center; margin-top: 30px;">
                                {{ $posts->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </main>
@endsection
