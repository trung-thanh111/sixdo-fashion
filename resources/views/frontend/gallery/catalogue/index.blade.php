@extends('frontend.homepage.layout')

@section('content')
    <div id="gallery-catalogue" class="page-body">
        <div class="art-catalogue-wrapper">
            <div class="uk-container uk-container-center">
                <div class="gallery-grid">
                    @foreach ($galleries as $key => $val)
                        @php
                            $title = $val->languages->first()->pivot->name ?? ($val->name ?? '');
                            $image = $val->image;
                            $href = write_url($val->languages->first()->pivot->canonical ?? ($val->canonical ?? ''));
                        @endphp

                        <div class="gallery-card-item" data-index="{{ $key }}">
                            <div class="news-item wow fadeInUp" data-wow-delay="{{ ($key % 3) * 0.1 }}s">
                                <a href="{{ $href }}" class="image-wrapper" title="{{ $title }}">
                                    <img src="{{ asset($image) }}" alt="{{ $title }}">
                                    <div class="hover-overlay">
                                        <h3 class="title">{{ $title }}</h3>
                                        <span class="view-collection">Xem chi tiết</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if (count($galleries) > 9)
                    <div class="show_btn" id="load-more-container" style="display: none;">
                        <button class="show_more" id="btn-load-more">xem thêm</button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.gallery-card-item');
            const loadMoreBtn = document.getElementById('btn-load-more');
            const container = document.getElementById('load-more-container');

            let visibleCount = 9;

            function updateVisibility() {
                let hasHidden = false;
                cards.forEach((card, index) => {
                    if (index < visibleCount) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                        hasHidden = true;
                    }
                });

                if (hasHidden) {
                    container.style.display = 'flex';
                } else {
                    container.style.display = 'none';
                }
            }

            if (cards.length > 9) {
                updateVisibility();
                loadMoreBtn.addEventListener('click', function() {
                    visibleCount += 9;
                    updateVisibility();
                });
            }
        });
    </script>
@endsection
