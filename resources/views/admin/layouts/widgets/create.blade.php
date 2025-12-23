
@if (!empty($configs))
    @php
        $array_image = [];
    @endphp
    @foreach ($configs as $config)
    @if ($config['tab'] == $tab_detail)
        @switch($config['type'])
        @case('text')
        <div class="form-group row ">
            <label class="control-label col-md-3 col-sm-3">
                <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
            </label>
            <div class="col-md-9 col-sm-9 ">
                <input type="text" name="{{ $config['field'] }}" value="{{ old($config['field']) }}"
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
                <input type="number" name="{{ $config['field'] }}" value="{{ old($config['field']) }}"
                    class="form-control @error($config['field']) is-invalid @enderror"
                    placeholder="{{ htmlspecialchars($config['name']) }}" />
            </div>
        </div>
        @break
        @case('image')
        @php
            array_push($array_image, array("field" => $config['field'], "value" => ""));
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
                            <input type="radio" checked="" value="1" id="optionsRadios1" name="{{ $config['field'] }}"> Không
                        </label>
                    </div>
                    <div class="radio">
                        <label>
                            <input type="radio" value="2" id="optionsRadios2" name="{{ $config['field'] }}"> Có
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
                    class="form-control @error($config['field']) is-invalid @enderror">{{ old($config['field']) }}</textarea>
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
                    class="form-control ckeditor-box @error($config['field']) is-invalid @enderror">{{ old($config['field']) }}</textarea>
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
                    {!! \App\Helpers\Helper::dropdownMenu($$dropdownlist_menu) !!}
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
                    <option value="{{ $item->id }}">
                        {{ $item->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
        @break
        @case('status')
        <div class="form-group row">
            <label class="control-label col-md-3 col-sm-3">
                <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
            </label>
            <div class="col-md-9 col-sm-9">
                <input name="{{ $config['field'] }}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle">
            </div>
        </div>
        @break
        @endswitch
    @endif
    @endforeach
@endif

@section('custom-scripts-product')
<script src="/frontend/js/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    @foreach($array_image as $item_image)
    $("#{{$item_image['field']}}").fileinput({
        theme: 'fas',
        showUpload: false,
        showCaption: false,
        browseClass: "btn btn-primary btn-lg",
        fileType: "any",
        previewFileIcon: "<i class='glyphicon glyphicon-king'></i>",
        overwriteInitial: false,
        allowedFileExtensions: ["jpg", "gif", "png", "jpeg", 'webp']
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
        previewFileIcon: "<i class='glyphicon glyphicon-king'></i>",
        overwriteInitial: false,
        allowedFileExtensions: ["jpg", "gif", "png", "jpeg", 'webp']
    });
    @endif
});
</script>
@endsection