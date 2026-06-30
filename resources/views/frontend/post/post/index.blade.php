@extends('frontend.homepage.layout')

@section('content')
    <main id="main" class="row-content c-box_root main-content">
        <div class="container row-item">
            <h1 class="title-n hide">{{ $post->languages->first()->pivot->name ?? $post->name }}</h1>
            <div class="c-box_news">
                <section class="body-news body-news-fix">
                    <div class="head">
                        <div class="info">
                            <p>
                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                {{ $post->created_at ? $post->created_at->format('H:i d/m/Y') : '' }}
                            </p>
                            {{-- <p>
                            <img src="{{ asset('userfiles/image/post/ic-pen.png') }}" alt="pen" class="img-responsive">
                            <span>SIXDO FASHION</span>
                        </p> --}}
                        </div>
                        <div class="share">
                            {{-- Social share icons if needed --}}
                        </div>
                    </div>

                    <h2 class="c-title_module">{{ $post->languages->first()->pivot->name ?? $post->name }}</h2>

                    <div class="c-content_detail">
                        {!! $contentWithToc ?? ($post->languages->first()->pivot->content ?? $post->content) !!}
                    </div>

                    {{-- Related News --}}
                    @if (isset($lastestNews) && count($lastestNews) > 0)
                        @php
                            $relatedPosts = $lastestNews->filter(function ($item) use ($post) {
                                return $item->id !== $post->id;
                            });
                        @endphp
                        @if ($relatedPosts->count() > 0)
                            <div class="c-box_other">
                                <h2 class="c-title">Có thể bạn quan tâm</h2>
                                @php
                                    $related = $relatedPosts->first();
                                    $relTitle = $related->languages->first()->pivot->name ?? '';
                                    $relHref = write_url($related->languages->first()->pivot->canonical ?? '');
                                    $relImage = asset($related->image);
                                @endphp
                                <div class="item-other">
                                    <a href="{{ $relHref }}" title="{{ $relTitle }}">
                                        <img src="{{ $relImage }}" alt="{{ $relTitle }}" class="img-responsive">
                                        {{-- <h3 class="c-name">{{ $relTitle }}</h3> --}}
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endif
                </section>
            </div>
        </div>
    </main>
@endsection
