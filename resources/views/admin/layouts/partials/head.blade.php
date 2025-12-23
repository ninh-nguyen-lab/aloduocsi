<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!-- Meta, title, CSS, favicons, etc. -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="{{ $config->favicon }}" type="image/ico" />

<title>{{ empty($title) ? config('app.name') : $title }}</title>

<!-- Bootstrap -->
<link href="/backend/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="/backend/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
<!-- bootstrap-progressbar -->
<link href="/backend/vendors/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
<!-- bootstrap-daterangepicker -->
<link href="/backend/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
<!-- Custom Theme Style -->
<link href="/backend/build/css/custom.min.css" rel="stylesheet">
<!-- Admin Theme Style -->
<link href="/backend/css/admin.css" rel="stylesheet">

@yield('custom-css')