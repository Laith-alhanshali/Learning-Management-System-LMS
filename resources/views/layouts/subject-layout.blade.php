@extends('layouts.main')

@section('content')
<div class="d-flex" style="height: 100%;">
    @include('layouts.side-navbar')
    <div class="flex-grow-1" style="max-height: 94vh; overflow: scroll; overflow-x: hidden; flex-grow: 1">
        @yield('page')
    </div>
</div>
@endsection