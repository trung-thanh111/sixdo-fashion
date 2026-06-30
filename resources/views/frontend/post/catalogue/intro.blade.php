@extends('frontend.homepage.layout')

@section('content')
    <div class="intro-container" style="padding: 60px 0; background: #fff;">
        <div class="uk-container uk-container-center" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            {{-- <h1 class="heading-10" style="text-align: center; margin-bottom: 40px; font-size: 24px; font-weight: bold; text-transform: uppercase; color: #000; letter-spacing: 1px;">
                <span>{{ $postCatalogue->name }}</span>
            </h1> --}}
            <div class="description" style="font-size: 16px; line-height: 1.8; color: #333;">
                {!! $introduce['block_1_content'] ?? '' !!}
            </div>
        </div>
    </div>
@endsection
