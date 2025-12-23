<div class="left_col scroll-view">
    <div class="navbar nav_title" style="border: 0;">
        <a href="{{ route('admin.dashboard') }}" class="site_title">
            <img src="{{ $config->image }}" alt="" class="logo_backend">
            {{-- <i class="fa fa-paw"></i> <span>{{ config('app.name') }}</span> --}}
        </a>
    </div>

    <div class="clearfix"></div>

    <!-- menu profile quick info -->
    <div class="profile clearfix">
        <div class="profile_pic">
            <img onerror="this.src='/backend/images/no-avatar-available.png';" src="{{ $user->avatar }}" alt="..." class="img-circle profile_img">
        </div>
        <div class="profile_info">
            <span>Welcome,</span>
            <h2>{{ $user->name }}</h2>
        </div>
    </div>
    <!-- /menu profile quick info -->

    <br />

    <!-- sidebar menu -->
    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
        <div class="menu_section">
            <ul class="nav side-menu">
                <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-laptop"></i> Dashboard</a></li>
                <li><a><i class="fa fa-th"></i> Danh mục <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Menu']) }}">Danh sách danh mục</a></li>
                        <li><a href="{{ route('creating.create', ['model' => 'Menu']) }}">Thêm mới danh mục</a></li>
                    </ul>
                </li>
                <li><a><i class="fa fa-archive"></i> Sản phẩm <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Product']) }}">Danh sách sản phẩm</a></li>
                        <li><a href="{{ route('creating.create', ['model' => 'Product']) }}">Thêm mới sản phẩm</a></li>
                    </ul>
                </li>
                <li><a><i class="fa fa-search"></i> Tra cứu <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Substance']) }}">Danh sách dược chất</a></li>
                        <li><a href="{{ route('creating.create', ['model' => 'Substance']) }}">Thêm mới dược chất</a></li>
                        <li><a href="{{ route('listing.index', ['model' => 'Medicine']) }}">Danh sách dược liệu</a></li>
                        <li><a href="{{ route('creating.create', ['model' => 'Medicine']) }}">Thêm mới dược liệu</a></li>
                    </ul>
                </li>
                <li><a><i class="fa fa-shopping-cart"></i> Đơn hàng <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Order']) }}">Danh sách đơn hàng</a></li>
                    </ul>
                </li>
                <li><a><i class="fa fa-object-group"></i> Thông tin phụ <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Subject']) }}">Danh sách đối tượng</a></li>
                        {{-- <li><a href="{{ route('creating.create', ['model' => 'Subject']) }}">Thêm đối tượng</a></li> --}}
                        <li><a href="{{ route('listing.index', ['model' => 'Brand']) }}">Danh sách thương hiệu</a></li>
                        {{-- <li><a href="{{ route('creating.create', ['model' => 'Brand']) }}">Thêm thương hiệu</a></li> --}}
                        <li><a href="{{ route('listing.index', ['model' => 'Origin']) }}">Danh sách xuất xứ</a></li>
                        {{-- <li><a href="{{ route('creating.create', ['model' => 'Origin']) }}">Thêm xuất xứ</a></li> --}}
                        <li><a href="{{ route('listing.index', ['model' => 'Pack']) }}">Danh sách quy cách đóng gói</a></li>
                        {{-- <li><a href="{{ route('creating.create', ['model' => 'Pack']) }}">Thêm quy cách đóng gói</a></li> --}}
                        <li><a href="{{ route('listing.index', ['model' => 'DosageForm']) }}">Danh sách dạng bào chế</a></li>
                    </ul>
                </li>
                <li><a><i class="fa fa-sliders"></i> Slider <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Slider']) }}">Danh sách slider</a></li>
                        <li><a href="{{ route('creating.create', ['model' => 'Slider']) }}">Thêm slider</a></li>
                    </ul>
                </li>
                {{-- <li><a><i class="fa fa-folder"></i> Thư mục <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Category']) }}">Danh sách thư mục</a></li>
                        <li><a href="{{ route('creating.create', ['model' => 'Category']) }}">Thêm thư mục</a></li>
                    </ul>
                </li> --}}
                <li><a><i class="fa fa-newspaper-o"></i> Tin tức <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Blog']) }}">
                            <i class="fa fa-list-alt"></i>Danh sách tin tức</a>
                        </li>
                        <li><a href="{{ route('creating.create', ['model' => 'Blog']) }}">
                            <i class="fa fa-pencil-square-o"></i>Thêm tin tức</a>
                        </li>
                        <li><a href="{{ route('listing.index', ['model' => 'Category']) }}">
                            <i class="fa fa-folder-o"></i>Danh sách thư mục</a>
                        </li>
                    </ul>
                </li>
                <li><a><i class="fa fa-user-md"></i> Bệnh <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Sick']) }}">
                            <i class="fa fa-list-alt"></i>Danh sách bệnh</a>
                        </li>
                        <li><a href="{{ route('creating.create', ['model' => 'Sick']) }}">
                            <i class="fa fa-pencil-square-o"></i>Thêm bệnh</a>
                        </li>
                        <li><a href="{{ route('listing.index', ['model' => 'BodyPart']) }}">
                            <i class="fa fa-blind"></i>Bộ phận cơ thể</a>
                        </li>
                        <li><a href="{{ route('listing.index', ['model' => 'CommonDisease']) }}">
                            <i class="fa fa-stethoscope"></i>Bệnh thường gặp</a>
                        </li>
                        <li><a href="{{ route('listing.index', ['model' => 'DiseaseGroup']) }}">
                            <i class="fa fa-indent"></i>Nhóm bệnh</a>
                        </li>
                    </ul>
                </li>
                <li><a><i class="fa fa-hospital-o"></i> Cửa hàng <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Store']) }}">Danh sách cửa hàng</a></li>
                        <li><a href="{{ route('creating.create', ['model' => 'Store']) }}">Thêm cửa hàng</a></li>
                    </ul>
                </li>
                <li><a><i class="fa fa-users"></i> Thành viên <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li><a href="{{ route('listing.index', ['model' => 'Admin']) }}">Danh sách thành viên</a></li>
                    </ul>
                </li>
                <li><a><i class="fa fa-cogs"></i> Cài đặt <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                        <li>
                            <a href="{{ route('editing.edit', ['model' => 'Config', 'id' => 1]) }}">
                                <i class="fa fa-edit" aria-hidden="true"></i>Thông tin chung
                            </a>
                        </li>
                        <li><a href="{{ route('listing.index', ['model' => 'Banner']) }}">
                            <i class="fa fa-picture-o" aria-hidden="true"></i>Danh sách banner
                            </a>
                        </li>
                        <li><a href="{{ route('listing.index', ['model' => 'Alphabet']) }}">
                            <i class="fa fa-sort-alpha-asc" aria-hidden="true"></i>Danh sách Alphabet
                            </a>
                        </li>
                        <li><a href="{{ route('listing.index', ['model' => 'PaymentMethod']) }}">
                            <i class="fa fa-credit-card" aria-hidden="true"></i>Phương thức thanh toán
                            </a>
                        </li>
                        <li><a href="{{ route('listing.index', ['model' => 'Document']) }}">
                            <i class="fa fa-book" aria-hidden="true"></i>Tài liệu
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <!-- /sidebar menu -->

    <!-- /menu footer buttons -->
    {{-- <div class="sidebar-footer hidden-small">
        <a data-toggle="tooltip" data-placement="top" title="Settings">
            <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
        </a>
        <a data-toggle="tooltip" data-placement="top" title="FullScreen">
            <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
        </a>
        <a data-toggle="tooltip" data-placement="top" title="Lock">
            <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
        </a>
        <a data-toggle="tooltip" data-placement="top" title="Logout" href="login.html">
            <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
        </a>
    </div> --}}
    <!-- /menu footer buttons -->
</div>