@if (!empty($configs))
    @foreach ($configs as $config)
        @if ($config['tab'] == $tab_detail)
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
            @case('image')
            @php
            $config_field = $record[$config['field']];
            @endphp
            <div class="form-group row ">
                <label class="control-label col-md-3 col-sm-3">
                    <h4>{{ $config['name'] }} {!! ($config['required']) ? '<span class="required">*</span>' : ''!!}</h4>
                </label>
                <div class="col-md-9 col-sm-9 ">
                    <input type="file" id="image" name="{{ $config['field'] }}" />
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
                        <option value="{{ $item->id }}" {{ $record[$config['field']]==$item->id ? 'selected' : ''}}>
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
                    <input name="{{ $config['field'] }}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" {{ ($record[$config['field']] == 2) ? 'checked' : '' }}>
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
    // Chọn hình ảnh sản phẩm
    $("#image").fileinput({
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
            @if(isset($config_field))
            "{{ $config_field }}"
            @endif
        ],
        initialPreviewConfig: [
            @if(isset($config_field))
            {
                caption: "{{ $config_field }}", 
                size: {{ Storage::exists($config_field) ? Storage::size($config_field) : 0 }}, 
                width: "120px", 
                url: "{$url}", 
                key: 1
            },
            @endif
        ]
    });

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
});
</script>
@endsection