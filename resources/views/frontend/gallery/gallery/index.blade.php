@extends('frontend.homepage.layout')
@section('content')
    <div id="gallery-detail" class="page-body" style="padding: 40px 0;">
        <div class="art-catalogue-wrapper">
            <div class="uk-container uk-container-center">
                <div class="art-detail ">
                    {!! $gallery->content !!}
                </div>
            </div>
        </div>
    </div>
@endsection
