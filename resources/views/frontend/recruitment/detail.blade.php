@extends('frontend.homepage.layout')

@section('content')
    <main id="main" class="row-content c-box_root main-content">
        <div class="container row-item">
            <h1 class="title-n hide">{{ $recruitment->languages->first()->pivot->name }}</h1>
            <div class="c-box_news" style="max-width: 800px; margin: 0 auto; padding: 40px 15px;">
                <section class="body-news body-news-fix">
                    <h2 class="c-title_module" style="font-size: 28px; font-weight: bold; margin-bottom: 20px; line-height: 1.4;">
                        {{ $recruitment->languages->first()->pivot->name }}
                    </h2>
                    
                    <div class="job-meta" style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 30px; padding: 15px; background: #f9f9f9; border-radius: 6px;">
                        <div>
                            <strong style="color: #666;">Loại hình:</strong>
                            <span style="font-weight: 600;">{{ $recruitment->languages->first()->pivot->type }}</span>
                        </div>
                        <div>
                            <strong style="color: #666;">Địa điểm:</strong>
                            <span style="font-weight: 600;">{{ $recruitment->languages->first()->pivot->province }}</span>
                        </div>
                        <div>
                            <strong style="color: #666;">Ngày hết hạn:</strong>
                            <span style="font-weight: 600; color: #d9534f;">
                                {{ (isset($recruitment->expiry_date) && !empty($recruitment->expiry_date)) ? \Carbon\Carbon::parse($recruitment->expiry_date)->format('d/m/Y') : 'Không giới hạn' }}
                            </span>
                        </div>
                    </div>

                    @if(!empty($recruitment->languages->first()->pivot->description))
                        <div class="job-description" style="font-style: italic; color: #555; margin-bottom: 30px; line-height: 1.6; font-size: 16px;">
                            {{ $recruitment->languages->first()->pivot->description }}
                        </div>
                    @endif

                    <div class="c-content_detail" style="line-height: 1.8; font-size: 15px;">
                        {!! $recruitment->languages->first()->pivot->content !!}
                    </div>

                    <div class="apply-section" style="margin-top: 50px; text-align: center; border-top: 1px solid #eee; padding-top: 30px;">
                        <p style="font-size: 16px; margin-bottom: 15px;">Bạn quan tâm đến vị trí này?</p>
                        <a href="mailto:tuyendung@sixdo.vn" class="btn btn-black" style="background: #000; color: #fff; padding: 12px 30px; font-weight: bold; text-transform: uppercase; border-radius: 4px; text-decoration: none; display: inline-block;">
                            Ứng tuyển ngay
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection
