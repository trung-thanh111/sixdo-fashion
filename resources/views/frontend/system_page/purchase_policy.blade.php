@extends('frontend.homepage.layout')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div class="page-content-detail">
        {!! $system['purchase_policy_content'] ?? '' !!}
    </div>
</div>
@endsection
