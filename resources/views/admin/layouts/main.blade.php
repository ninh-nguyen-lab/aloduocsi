<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.layouts.partials.head')
</head>

<body class="nav-md">
    <div class="container body">
        <div class="main_container">
            <div class="col-md-3 left_col">
                @include('admin.layouts.partials.navbar')
            </div>

            <!-- top navigation -->
            <div class="top_nav">
                @include('admin.layouts.partials.top-nav')
            </div>
            <!-- /top navigation -->

            <!-- page content -->
            <div class="right_col" role="main">
                @yield('content')
            </div>
            <!-- /page content -->

            <!-- footer content -->
            <footer>
                <div class="pull-right">
                    {{ config('app.name') }} - Thiết kế bởi <a href="https://tmbranding.vn/">TM Branding</a>
                </div>
                <div class="clearfix"></div>
            </footer>
            <!-- /footer content -->
        </div>
    </div>

    @include('admin.layouts.partials.footer')
</body>

</html>