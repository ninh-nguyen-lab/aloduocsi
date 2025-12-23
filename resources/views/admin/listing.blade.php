@extends('admin.layouts.main')
@section('custom-css')
<!-- bootstrap-toggle -->
<link href="/backend/vendors/bootstrap-toggle/bootstrap-toggle.min.css" rel="stylesheet">
@endsection
@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>{{ $title }}</h3>
        </div>
        @if ($created)
        <div class="title_right text-right">
            <a href="/admin/creating/{{$modelName}}" class="btn btn-info">Thêm mới</a>
        </div>
        @endif
    </div>

    <div class="clearfix"></div>

    <div class="row" style="display: block;">
        <div class="col-md-12 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    @include('admin.alert')
                    @if ($filter)
                    <form action="{{ route('listing.index', ['model' => $modelName]) }}" method="POST" class="filter-form">
                        @csrf
                        <fieldset>
                            <legend>Tìm kiếm: </legend>
                            @foreach ($configs as $config)
                                @if (!empty($config['filter']))
                                    @switch($config['filter'])
                                        @case("equal")
                                            <div class="filter-item col-md-3">
                                                <label for="">{{ $config['name'] }}: </label>
                                                <input type="text" name="{{ $config['field'] }}" value="{{ (!empty($config['filter_value'])) ? $config['filter_value'] : "" }}">
                                            </div>
                                            @break
                                        @case("like")
                                            <div class="filter-item col-md-3">
                                                <label for="">{{ $config['name'] }}: </label>
                                                <input type="text" name="{{ $config['field'] }}" value="{{ (!empty($config['filter_value'])) ? $config['filter_value'] : "" }}">
                                            </div>
                                            @break
                                        @case("between")
                                            <div class="filter-item col-md-6">
                                                <label for="">{{ $config['name'] }} từ: </label>
                                                <input type="text" name="{{ $config['field'] }}[from]" value="{{ (!empty($config['filter_from_value'])) ? $config['filter_from_value'] : "" }}">
                                                <label for=""> Đến: </label>
                                                <input type="text" name="{{ $config['field'] }}[to]" value="{{ (!empty($config['filter_to_value'])) ? $config['filter_to_value'] : "" }}">
                                            </div>
                                            @break
                                            
                                    @endswitch
                                @endif
                            @endforeach
                            <div class="col-md-12 text-center mt-mb-3">
                                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                            </div>
                        </fieldset>
                    </form>
                    <div class="clearfix"></div>
                    @endif
                </div>
                <div class="x_content">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                @foreach ($configs as $config)
                                    @if (!empty($config['sort']))
                                        @if ($orderBy['field'] == $config['field'])
                                            @if ($orderBy['sort'] == "desc")
                                                <th>{{ $config['name'] }} 
                                                    <a href="{{ route('listing.index', ['model' => $modelName, 'sort' => $config['field'].'_asc']) }}">
                                                        <i class="fa fa-sort-desc" aria-hidden="true"></i>
                                                    </a>
                                                </th>
                                            @else
                                                <th>{{ $config['name'] }} 
                                                    <a href="{{ route('listing.index', ['model' => $modelName, 'sort' => $config['field'].'_desc']) }}">
                                                        <i class="fa fa-sort-asc" aria-hidden="true"></i>
                                                    </a>
                                                </th>
                                            @endif
                                        @else
                                            <th>{{ $config['name'] }} 
                                                <a href="{{ route('listing.index', ['model' => $modelName, 'sort' => $config['field'].'_desc']) }}">
                                                    <i class="fa fa-sort" aria-hidden="true"></i>
                                                </a>
                                            </th>
                                        @endif
                                    @else
                                    <th>{{ $config['name'] }}</th>
                                    @endif
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @if ($recursive)
                            {!! \App\Helpers\Helper::menu($records, strtolower($modelName)) !!}
                            @else
                            @php
                                $model_name = strtolower($modelName);
                            @endphp
                            @foreach ($records as $record)
                            <tr>
                                @foreach ($configs as $config)
                                @switch($config['type'])
                                    @case("text")
                                        <td>{{ $record[$config['field']] }}</td>
                                        @break
                                    @case("ckeditor")
                                        <td>{!! $record[$config['field']] !!}</td>
                                        @break
                                    @case("image")
                                        <td><img onerror="this.src='/backend/images/no-image-available.png';" src="{{ $record[$config['field']] }}" alt="{{ $record->name }}" height="100px"></td>
                                        @break
                                    @case("price")
                                        <td>{{ number_format($record[$config['field']], 0, ",", ".") }}đ</td>
                                        @break
                                    @case("dropdownListParent")
                                        @php
                                            $dropdown_parent_model = strtolower($config['dropdown_list']['model']);
                                        @endphp
                                        <td>{{ $record->$dropdown_parent_model->name }}</td>
                                        @break
                                    @case("dropdownListMenu")
                                        @php
                                            $dropdown_menu_model = strtolower($config['dropdown_list']['model']);
                                        @endphp
                                        <td>{{ $record->$dropdown_menu_model->name }}</td>
                                        @break
                                    @case("dropdownList")
                                        @php
                                            $dropdown_model = strtolower($config['dropdown_list']['model']);
                                        @endphp
                                        <td>{{ $record->$dropdown_model->name }}</td>
                                        @break
                                    @case("status")
                                        <td style="width:100px;" class="text-center">
                                        <input data-id="{{ $record->id }}" data-field="{{ $config['field'] }}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" {{ ($record[$config['field']] == 2) ? 'checked' : '' }}>
                                        </td>
                                        @break
                                    @case("detail")
                                        <td style="width:130px;" class="text-center">
                                            <a class="btn btn-info btn-xs" href="/admin/detail/{{$modelName}}/{{ $record->id }}">
                                                <i class="fa fa-info-circle" aria-hidden="true"></i> {{ $config['name'] }}
                                            </a>
                                        </td>
                                        @break
                                    @case("edit")
                                        <td style="width:105px;" class="text-center">
                                            <a class="btn btn-primary btn-xs" href="/admin/editing/{{$modelName}}/{{ $record->id }}"><i class="fa fa-edit" aria-hidden="true"></i> {{ $config['name'] }}</a></td>
                                        @break
                                    @case("delete")
                                        <td style="width:105px;" class="text-center">
                                            <form method="POST" action="{{ route("deleting.destroy", ["model" => $modelName, "id" => $record->id]) }}">
                                                @csrf
                                                <input name="_method" type="hidden" value="DELETE">
                                                <button type="submit" class="btn btn-xs btn-danger btn-flat show_confirm" data-toggle="tooltip" title="Delete">
                                                <i class="fa fa-trash"></i> {{ $config['name'] }}
                                                </button>
                                            </form>
                                        </td>
                                        @break
                                    @case("relationship")
                                        @php
                                            $custom_model = strtolower($config['relationship_list']['model']);
                                        @endphp
                                        <td>{{ $record->$custom_model->{$config['field']} }}</td>
                                        @break
                                    @default
                                        <td>{{ $record[$config['field']] }}</td>
                                @endswitch
                                @endforeach
                            </tr>
                            @endforeach
                            @endif

                        </tbody>
                    </table>
                    {{ $records->links("pagination::bootstrap-4") }}
                </div>
            </div>
        </div>

        <div class="clearfix"></div>
    </div>
</div>
@endsection

@section('custom-scripts')
<!-- bootstrap-toggle -->
<script src="/backend/vendors/bootstrap-toggle/bootstrap-toggle.min.js"></script>
<script type="text/javascript">
    $(function() {
        $('.toggle-class').change(function() {
            var status = $(this).prop('checked') == true ? 2 : 1; 
            var record_id = $(this).data('id');
            var status_field = $(this).data('field'); 

            $.ajax({
                type: "GET",
                dataType: "json",
                url: '{{ route('editing.changeStatus', ['model' => $modelName]) }}',
                data: {'status': status, 'record_id': record_id, 'model' : '{{$modelName}}', 'status_field' : status_field},
                success: function(data){
                    swal({
                        icon: 'success',
                        title: 'Thành công.',
                        text: data.success
                    });
                }
            });
        })
    })

    $('.show_confirm').click(function(event) {
        var form =  $(this).closest("form");
        var name = $(this).data("name");
        event.preventDefault();
        swal({
            title: `Bạn có chắc muốn xóa dòng này không?`,
            text: "Nếu như bạn xóa, dòng dữ liệu này sẽ không thể khôi phục.",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => {
            if (willDelete) {
            form.submit();
            }
        });
    });
</script>
@endsection