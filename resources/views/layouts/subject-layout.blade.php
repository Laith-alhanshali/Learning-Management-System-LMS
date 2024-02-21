@extends('layouts.main')

@section('content')
<div class="d-flex" style="height: 100%;">
    @include('layouts.side-navbar')
    <div class="flex-grow-1" style="max-height: 94vh; overflow-y: auto; overflow-x: hidden;">
        <div class="d-flex align-items-center justify-content-between" style="margin-top: 50px;">
            <div class="d-flex align-items-center" style="padding: 0 15px; margin-bottom: 20px;">
                <button type="button" id="courseMenuToggle" class="btn btn-outline-primary toggle-btn mr-3">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="subject-header" style="font-weight: 600; font-size: 1.25rem; display: block; margin-left: 20px;">
                    {{$subject->created_at->format('Y-m-d')}} - {{ $subject->subject_code }} - {{ $subject->name }}
                </span>
            </div>

        </div>
        <hr style="border-top: 2px solid #555; margin-left: 15px; margin-right: 15px; margin-top: 0;"> <!-- Reduced top margin -->
        @yield('page')
    </div>
</div>
<script>
    document.getElementById('courseMenuToggle').addEventListener('click', function() {
        document.getElementById('sideNav').classList.toggle('active');
    });
</script>
@endsection