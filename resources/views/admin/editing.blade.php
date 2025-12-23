@extends('admin.layouts.main')
@section('custom-css')
<!-- bootstrap-toggle -->
<link href="/backend/vendors/bootstrap-toggle/bootstrap-toggle.min.css" rel="stylesheet">
<!-- Các css dành cho thư viện bootstrap-fileinput -->
<link href="{{ asset('/backend/vendors/bootstrap-fileinput/css/fileinput.css') }}" media="all" rel="stylesheet"
    type="text/css" />
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" crossorigin="anonymous">
<link href="{{ asset('/backend/vendors/bootstrap-fileinput/themes/explorer-fa5/theme.css') }}" media="all"
    rel="stylesheet" type="text/css" />
<!-- default icons used in the plugin are from Bootstrap 5.x icon library (which can be enabled by loading CSS below) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.min.css"
    crossorigin="anonymous">
@endsection
@section('content')
<div class="page-title">
    <div class="title_left">
        <h3>{{ $title }}</h3>
    </div>
</div>

<div class="clearfix"></div>
<div class="row" style="display: block;">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            @include('admin.alert')
            <div class="x_content">
                <br />
                @if ($modelName == "product")
                    @include('admin.products.edit')
                @else
                <form action="{{ route('editing.update', ['model' => $modelName, 'id' => $record->id]) }}" method="POST"
                    class="form-horizontal form-label-left" enctype="multipart/form-data">
                    @csrf
                    @if (!empty($configs))
                    @php
                        $array_image = [];
                    @endphp
                    @foreach ($configs as $config)
                    @switch($config['type'])
                    @case('text')
                    <div class="form-group row ">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <input type="text" name="{{ $config['field'] }}" value="{{ $record[$config['field']] }}"
                                class="form-control @error($config['field']) is-invalid @enderror"
                                placeholder="{{ htmlspecialchars($config['name']) }}" />
                        </div>
                    </div>
                    @break
                    @case('number')
                    <div class="form-group row ">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <input type="text" name="{{ $config['field'] }}" value="{{ $record[$config['field']] }}"
                                class="form-control @error($config['field']) is-invalid @enderror"
                                placeholder="{{ htmlspecialchars($config['name']) }}" />
                        </div>
                    </div>
                    @break
                    @case('favicon')
                    @php
                        $config_field_favicon = $record[$config['field']];
                    @endphp
                    <div class="form-group row ">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <input type="file" id="favicon" name="{{ $config['field'] }}" />
                        </div>
                    </div>
                    @break
                    @case('image')
                    @php
                        array_push($array_image, array("field" => $config['field'], "value" => $record[$config['field']]));
                    @endphp
                    <div class="form-group row ">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <input type="file" id="{{ $config['field'] }}" name="{{ $config['field'] }}" />
                        </div>
                    </div>
                    @break
                    @case('images')
                    @php
                        $field_images = $config['field'];
                        $model_images = $config['model_images'];
                    @endphp
                    <div class="form-group row ">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <input id="images" type="file" name="{{ $config['field'] }}[]" multiple>
                        </div>
                    </div>
                    @break
                    @case('tag')
                    @php
                        $field_tag = $config['field'];
                    @endphp
                    <div class="form-group row">
                        <label class="control-label col-md-3 col-sm-3 ">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 mb-4">
                            <input id="product_tags" name="{{ $config['field'] }}" type="text" value="{{ $record[$config['field']] }}"/>
                        </div>
                    </div>
                    @break
                    @case('checkboxes')
                    <div class="form-group row">
                        <label class="control-label col-md-3 col-sm-3 ">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9">
                            <div class="checkbox">
                                <h6>
                                <div class="radio">
                                    <label>
                                        <input type="radio" {{ $record[$config['field']] == 1 ? 'checked' : '' }} value="1" id="optionsRadios1" name="{{ $config['field'] }}"> Không
                                    </label>
                                </div>
                                <div class="radio">
                                    <label>
                                        <input type="radio" {{ $record[$config['field']] == 2 ? 'checked' : '' }} value="2" id="optionsRadios2" name="{{ $config['field'] }}"> Có
                                    </label>
                                </div>
                                </h6>
                            </div>
                        </div>
                    </div>
                    @break
                    @case('textarea')
                    <div class="form-group row">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <textarea id="{{ $config['field'] }}" name="{{ $config['field'] }}" rows="6"
                                class="form-control @error($config['field']) is-invalid @enderror">{{ $record[$config['field']] }}</textarea>
                        </div>
                    </div>
                    @break
                    @case('ckeditor')
                    <div class="form-group row">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <textarea id="{{ $config['field'] }}" name="{{ $config['field'] }}"
                                class="form-control ckeditor-box @error($config['field']) is-invalid @enderror">{{ $record[$config['field']] }}</textarea>
                        </div>
                    </div>
                    @break
                    @case('dropdownListParent')
                    @php
                        $dropdownlist_menu = $config['dropdown_list']['name'];
                    @endphp
                    <div class="form-group row">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <select class="form-control" name="{{ $config['field'] }}">
                                <option value="{{ $config['dropdown_list']['default_value'] }}">
                                    {{ $config['dropdown_list']['default_text'] }}
                                </option>
                                {!! \App\Helpers\Helper::dropdownMenu($$dropdownlist_menu, 0, '', $record[$config['field']]) !!}
                            </select>
                        </div>
                    </div>
                    @break
                    @case('dropdownList')
                    @php
                        $dropdown_list = $config['dropdown_list']['name'];
                    @endphp
                    <div class="form-group row">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <select class="form-control" name="{{ $config['field'] }}">
                                @foreach ($$dropdown_list as $item)
                                <option value="{{ $item->id }}" {{ $record[$config['field']] == $item->id ? 'selected' : ''}}>
                                    {{ $item->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @break
                    @case('dropdownListMenu')
                    @php
                    $dropdownlist_menu = $config['dropdown_list']['name'];
                    @endphp
                    <div class="form-group row">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <select class="form-control" name="{{ $config['field'] }}">
                                {!! \App\Helpers\Helper::dropdownMenu($$dropdownlist_menu, 0, '', $record[$config['field']]) !!}
                            </select>
                        </div>
                    </div>
                    @break
                    @case('modal')
                    @php
                        $field_name = $config['field'];
                    @endphp
                    <div class="form-group row">
                        <label class="control-label col-md-3 col-sm-3">
                            <h4>{{ $config['name'] }}</h4>
                        </label>
                        <div class="col-md-9 col-sm-9 ">
                            <div class="container">
                                <div align="right" style="margin-bottom:5px;">
                                    <button type="button" name="add_{{ $field_name }}" id="add_{{ $field_name }}" class="btn btn-primary"
                                        data-toggle="modal" data-target=".{{ $field_name }}-modal">Thêm {{ $config['name'] }}</button>
                                    <div class="modal fade {{ $field_name }}-modal" id="{{ $field_name }}_modal" tabindex="-1" role="dialog"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title" id="{{ $field_name }}Label">Thêm {{ $config['name'] }}</h4>
                                                    <button type="button" class="close" data-dismiss="modal"><span
                                                            aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label>Tên gọi</label>
                                                        <input type="text" id="{{ $field_name }}" class="form-control" />
                                                        <span id="error_{{ $field_name }}" class="text-danger"></span>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Tên khác</label>
                                                        <input type="text" id="{{ $field_name }}_content" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <input type="hidden" id="hidden_{{ $field_name }}_row_id" />
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                                                    <button type="button" name="save_{{ $field_name }}" id="save_{{ $field_name }}"
                                                        class="btn btn-primary">Thêm</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br />
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="{{ $field_name }}_data">
                                        <tr>
                                            <th>Tên gọi</th>
                                            <th>Tên khác</th>
                                            <th>Sửa</th>
                                            <th>Xóa</th>
                                        </tr>
                                    </table>
                                </div>
                                <br />
                            </div>
                        </div>
                    </div>
                    @break
                    @endswitch
                    @endforeach
                    @endif
                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-9 col-sm-9  offset-md-3">
                            @if ($modelName != 'config')
                            <a href="/admin/listing/{{ $modelName }}" class="btn btn-danger">Hủy</a>
                            @endif
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<!-- Các script dành cho thư viện bootstrap-fileinput -->
<script src="{{ asset('/backend/vendors/bootstrap-fileinput/js/plugins/sortable.js') }}" type="text/javascript">
</script>
<script src="{{ asset('/backend/vendors/bootstrap-fileinput/js/fileinput.js') }}" type="text/javascript"></script>
<script src="{{ asset('/backend/vendors/bootstrap-fileinput/js/locales/fr.js') }}" type="text/javascript"></script>
<script src="{{ asset('/backend/vendors/bootstrap-fileinput/themes/fa5/theme.js') }}" type="text/javascript"></script>
<script src="{{ asset('/backend/vendors/bootstrap-fileinput/themes/explorer-fa5/theme.js') }}" type="text/javascript">
</script>

<script>
    $(document).ready(function() {
        @if(isset($field_tag))
        $('#product_tags').tagsInput({
            'defaultText':'Thêm tag',
            'width':'100%',
        });
        @endif
        @if(isset($config_field_favicon))
        $("#favicon").fileinput({
            theme: 'fas',
            showUpload: false,
            showCaption: false,
            browseClass: "btn btn-primary btn-lg",
            fileType: "any",
            append: false,
            showRemove: false,
            autoReplace: true,
            previewFileIcon: "<i class='glyphicon glyphicon-king'></i>",
            overwriteInitial: false,
            allowedFileExtensions: ["jpg", "gif", "png", "jpeg", 'webp', 'ico'],
            initialPreviewShowDelete: false,
            initialPreviewAsData: true,
            initialPreview: [
                @if(isset($config_field_favicon))
                "{{ $config_field_favicon }}"
                @endif
            ],
            initialPreviewConfig: [
                @if(isset($config_field_favicon))
                {
                    caption: "{{ $config_field_favicon }}", 
                    size: {{ Storage::exists($config_field_favicon) ? Storage::size($config_field_favicon) : 0 }}, 
                    width: "120px", 
                    url: "{$url}", 
                    key: 1
                },
                @endif
            ]
        });
        @endif
        
        @foreach($array_image as $item_image)
        $("#{{$item_image['field']}}").fileinput({
            theme: 'fas',
            showUpload: false,
            showCaption: false,
            browseClass: "btn btn-primary btn-lg",
            fileType: "any",
            append: false,
            showRemove: false,
            autoReplace: true,
            previewFileIcon: "<i class='glyphicon glyphicon-king'></i>",
            overwriteInitial: false,
            allowedFileExtensions: ["jpg", "gif", "png", "jpeg", 'webp'],
            initialPreviewShowDelete: false,
            initialPreviewAsData: true,
            initialPreview: [
                "{{ $item_image['value'] }}"
            ],
            initialPreviewConfig: [
                {
                    caption: "{{ $item_image['value'] }}", 
                    size: {{ Storage::exists($item_image['value']) ? Storage::size($item_image['value']) : 0 }}, 
                    width: "120px", 
                    url: "{$url}", 
                    key: 1
                }
            ]
        });
        @endforeach

        @if(isset($field_images))
        // Ô nhập liệu cho phép chọn nhiều hình ảnh cùng lúc (các hình ảnh liên quan đến sản phẩm)
        $("#images").fileinput({
            theme: 'fas',
            showUpload: false,
            showCaption: false,
            browseClass: "btn btn-primary btn-lg",
            fileType: "any",
            append: false,
            showRemove: false,
            autoReplace: true,
            previewFileIcon: "<i class='glyphicon glyphicon-king'></i>",
            overwriteInitial: false,
            allowedFileExtensions: ["jpg", "gif", "png", "jpeg", 'webp'],
            initialPreviewShowDelete: false,
            initialPreviewAsData: true,
            initialPreview: [
                @foreach($record->images()->get() as $image)
                "{{ asset('storage/'.$model_images['store_as'].'/' . $image->name) }}",
                @endforeach
            ],
            initialPreviewConfig: [
                @foreach($record->images()->get() as $index => $image)
                {
                    caption: "{{ $image->name }}", 
                    size: {{ Storage::exists('public/'.$model_images["store_as"].'/' . $image->name) ? Storage::size('public/'.$model_images["store_as"].'/' . $image->name) : 0 }}, 
                    width: "120px", 
                    url: "{$url}", 
                    key: {{ ($index + 1) }}
                },
                @endforeach
            ]
        });
        @endif

        @if(isset($field_name))
        // Thêm modal
        var count_modal = 0;

        @foreach($record->$field_name()->get() as $index => $item_modal)
        {
            count_item = {{$index}} + 1;
            output = '<tr id="{{$field_name}}_row_' + count_item + '">';
            output += '<td>{!! $item_modal->name !!}<input type="hidden" name="hidden_{{$field_name}}[]" id="{{$field_name}}' + count_item + '" class="{{$field_name}}" value="{!! $item_modal->name !!}" /></td>';
            output += '<td>{!! $item_modal->content !!}<input type="hidden" name="hidden_{{$field_name}}_content[]" id="{{$field_name}}_content' + count_item + '" value="{!! $item_modal->content !!}" /></td>';
            output += '<td><button type="button" id="' + count_item + '" name="view_{{$field_name}}_details" class="btn btn-warning view_{{$field_name}}_details" data-toggle="modal"'+
                'data-target=".{{$field_name}}-modal">Sửa câu hỏi</button></td>';
            output += '<td><button type="button" name="remove_{{$field_name}}_details" class="btn btn-danger btn-xs remove_{{$field_name}}_details" id="' + count_item + '">Xóa câu hỏi</button></td>';
            output += '</tr>';
            $('#{{$field_name}}_data').append(output);
        }
        @endforeach

        $('#add_{{$field_name}}').click(function () {
            $('#{{$field_name}}Label').text('Thêm');
            $('#{{$field_name}}').val('');
            $('#{{$field_name}}_content').val('');
            $('#error_{{$field_name}}').text('');
            $('#{{$field_name}}').css('border-color', '');
            $('#save_{{$field_name}}').text('Thêm');
        });

        $('#save_{{$field_name}}').click(function () {
            var error_modal = '';
            var modal = '';
            var modal_content = $('#{{$field_name}}_content').val();

            if ($('#{{$field_name}}').val() == '') {
                error_modal = 'Trường bắt buộc nhập';
                $('#error_{{$field_name}}').text(error_modal);
                $('#{{$field_name}}').css('border-color', '#cc0000');
                modal = '';
            }
            else {
                error_modal = '';
                $('#error_{{$field_name}}').text(error_modal);
                $('#{{$field_name}}').css('border-color', '');
                modal = $('#{{$field_name}}').val();
            }

            if (error_modal != '') {
                return false;
            }
            else {
                if ($('#save_{{$field_name}}').text() == 'Thêm') {
                    count_modal = count_modal + 1;
                    output_modal = '<tr id="{{$field_name}}_row_' + count_modal + '">';
                    output_modal += '<td>' + modal + ' <input type="hidden" name="hidden_{{$field_name}}[]" id="{{$field_name}}' + count_modal + '" class="{{$field_name}}" value="' + modal + '" /></td>';
                    output_modal += '<td>' + modal_content + ' <input type="hidden" name="hidden_{{$field_name}}_content[]" id="{{$field_name}}_content' + count_modal + '" value="' + modal_content + '"/></td>';
                    output_modal += '<td><button type="button" id="' + count_modal + '" name="view_{{$field_name}}_details" class="btn btn-warning view_{{$field_name}}_details" data-toggle="modal"'+
                        'data-target=".{{$field_name}}-modal">Sửa</button></td>';
                    output_modal += '<td><button type="button" name="remove_{{$field_name}}_details" class="btn btn-danger btn-xs remove_{{$field_name}}_details" id="' + count_modal + '">Xóa</button></td>';
                    output_modal += '</tr>';
                    $('#{{$field_name}}_data').append(output_modal);
                }
                else {
                    var row_id = $('#hidden_{{$field_name}}_row_id').val();
                    output_modal = '<td>' + modal + ' <input type="hidden" name="hidden_{{$field_name}}[]" id="{{$field_name}}' + row_id + '" class="{{$field_name}}" value="' + modal + '" /></td>';
                    output_modal += '<td>' + modal_content + ' <input type="hidden" name="hidden_{{$field_name}}_content[]" id="{{$field_name}}_content' + row_id + '" value="' + modal_content + '" /></td>';
                    output_modal += '<td><button type="button" id="' + row_id + '" name="view_{{$field_name}}_details" class="btn btn-warning view_{{$field_name}}_details" data-toggle="modal"'+
                        'data-target=".{{$field_name}}-modal">Sửa</button></td>';
                    output_modal += '<td><button type="button" name="remove_{{$field_name}}_details" class="btn btn-danger btn-xs remove_{{$field_name}}_details" id="' + row_id + '">Xóa</button></td>';
                    $('#{{$field_name}}_row_' + row_id + '').html(output_modal);
                }
                $('#{{$field_name}}_modal').modal('hide');
            }
        });

        $(document).on('click', '.view_{{$field_name}}_details', function () {
            var row_id = $(this).attr("id");
            var modal = $('#{{$field_name}}' + row_id + '').val();
            var modal_content = $('#{{$field_name}}_content' + row_id + '').val();
            $('#{{$field_name}}').val(modal);
            $('#{{$field_name}}_content').val(modal_content);
            $('#save_{{$field_name}}').text('Sửa');
            $('#hidden_{{$field_name}}_row_id').val(row_id);
            $('#{{$field_name}}Label').text('Sửa');
            $('#{{$field_name}}_modal').modal('open');
        });

        $(document).on('click', '.remove_{{$field_name}}_details', function () {
            var row_id = $(this).attr("id");
            swal({
                title: `Cảnh báo`,
                text: "Bạn có chắc muốn xóa dòng này không?",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $('#{{$field_name}}_row_' + row_id + '').remove();
                } else {
                    return false;
                }
            });
        });
        @endif
    });
</script>
@endsection