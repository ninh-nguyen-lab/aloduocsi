{{-- View này sẽ kế thừa giao diện từ `layouts.master` --}}
@extends('layouts.main')

{{-- Thay thế nội dung vào Placeholder `custom-css` của view `layouts.master` --}}
@section('custom-css')
@endsection

{{-- Thay thế nội dung vào Placeholder `main-content` của view `layouts.master` --}}
@section('main-content')
<!-- Slider -->
@include('widgets.slider')
<!-- Search -->
{{-- @include('widgets.search') --}}
<!-- Banner -->
@include('widgets.banner')

@include('pages.home')

@endsection

{{-- Thay thế nội dung vào Placeholder `custom-scripts` của view `layouts.master` --}}
@section('custom-scripts')
<script src="/frontend/js/fn_home.js" type="text/javascript"></script>
@endsection