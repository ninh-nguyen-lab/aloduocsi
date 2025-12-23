<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<style data-rc-order="prepend" rc-util-key="@ant-design-icons">
    
</style>

<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale = 1.0, maximum-scale=1.0, user-scalable=no">
<meta name="facebook-domain-verification" content="19bpiba0ddr6jgwbc35el9ryegzokh">
<style type="text/css">
    
</style>
<link rel="shortcut icon" href="{{ $config->favicon }}">
<title>{{ (!empty($head['title'])) ? $head['title'] : $config->headline }}</title>
<meta name="copyright" content="{{ $config->name }}">
<meta name="author" content="{{ $config->name }}">
<meta name="robots" content="INDEX,FOLLOW">
<meta property="og:locale" content="vi_VN">
<meta property="og:type" content="article">
<meta property="og:site_name" content="{{ $config->name }}">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="/frontend/css/allv3.css">
<!-- Font Awesome -->
<link href="/frontend/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">

<link rel="canonical" href="https://aloduocsi.com.vn/">
<meta property="og:url" content="https://aloduocsi.com.vn">
<meta name="description" content="{!! (!empty($head['description'])) ? $head['description'] : $config->description !!}">
<meta property="og:title" content="{{ (!empty($head['title'])) ? $head['title'] : $config->headline }}">
<meta property="og:description" content="{!! (!empty($head['description'])) ? $head['description'] : $config->description !!}">
<meta property="og:image" content="{{ $config->image }}">
<style>
::-webkit-scrollbar {
    scroll-behavior: auto;
}
::-webkit-scrollbar-thumb {
    background-color: #52637a
}
</style>
<script src="/frontend/js/jquery-3.1.0.min.js" type="text/javascript"></script>
{{-- <script src="/frontend/js/OneSignalPageSDKES6.js.download" async=""></script> --}}
<link rel="stylesheet" href="/frontend/css/main.css">
{{-- <link rel="stylesheet" type="text/css" href="/frontend/css/3.css"> --}}
@yield('custom-css')