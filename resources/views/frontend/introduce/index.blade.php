@extends('frontend.homepage.layout')

@section('content')
    <div class="brand-story-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8 brand-story-col">
                    <div class="brand-card">
                        <div class="brand-story-content">
                            {!! $introduces['block_1_content'] ?? '' !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
