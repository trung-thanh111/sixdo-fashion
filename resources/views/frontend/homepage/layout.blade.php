<!DOCTYPE html>
<html lang="en">
    <head>
        {{-- {{ $system['script_1'] }} --}}
        @vite('resources/css/app.scss')
        @include('frontend.component.head')
    </head>
    @if(isset($schema))
        {!! $schema !!}
    @endif
    <body>
        @include('frontend.component.header')
        @yield('content')
        @include('frontend.component.footer')
        @include('frontend.component.script')
        @vite('resources/js/app.js')
        {{-- {{ $system['script_2'] }} --}}
    </body>
</html>