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
                <form action="{{ route('editing.update', ['model' => $modelName, 'id' => $record->id]) }}" method="POST"
                    class="form-horizontal form-label-left" enctype="multipart/form-data">
                    @csrf
                    <ul class="nav nav-tabs bar_tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="information-tab" data-toggle="tab" href="#information" role="tab"
                                aria-controls="information" aria-selected="true">
                                <h4>Thông tin cơ bản</h4>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="detail-tab" data-toggle="tab" href="#detail" role="tab" aria-controls="detail"
                                aria-selected="false">
                                <h4>Thông tin chi tiết</h4>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="extra-tab" data-toggle="tab" href="#extra" role="tab" aria-controls="extra"
                                aria-selected="false">
                                <h4>Thông tin phụ</h4>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show pt-4 active" id="information" role="tabpanel" aria-labelledby="information-tab">
                            @include('admin.layouts.widgets.edit', ['tab_detail' => 'information'])
                        </div>
                        <div class="tab-pane fade pt-4" id="detail" role="tabpanel" aria-labelledby="detail-tab">
                            @include('admin.layouts.widgets.edit', ['tab_detail' => 'detail'])
                        </div>
                        <div class="tab-pane fade pt-4" id="extra" role="tabpanel" aria-labelledby="extra-tab">
                            @include('admin.layouts.widgets.edit', ['tab_detail' => 'extra'])
                            <div class="form-group row">
                                <label class="control-label col-md-3 col-sm-3">
                                    <h4>Thành phần</h4>
                                </label>
                                <div class="col-md-9 col-sm-9 ">
                                    <div class="container">
                                        <div align="right" style="margin-bottom:5px;">
                                            <button type="button" name="add_ingredients" id="add_ingredients" class="btn btn-primary"
                                                data-toggle="modal" data-target=".bs-example-modal-lg">Thêm thành phần</button>
                                            <div class="modal fade bs-example-modal-lg" id="ingredients_modal" tabindex="-1"
                                                role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="ingredientsLabel">Thêm thành phần</h4>
                                                            <button type="button" class="close" data-dismiss="modal"><span
                                                                    aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label>Thành phần</label>
                                                                <input type="text" id="ingredients" class="form-control" />
                                                                <span id="error_ingredients" class="text-danger"></span>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Hàm lượng</label>
                                                                <input type="text" id="product_content" class="form-control" />
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <input type="hidden" id="hidden_row_id" />
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Đóng</button>
                                                            <button type="button" name="save_ingredients" id="save_ingredients"
                                                                class="btn btn-primary">Thêm</button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br />
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="ingredient_data">
                                                <tr>
                                                    <th>Thành phần</th>
                                                    <th>Hàm lượng</th>
                                                    <th>Sửa</th>
                                                    <th>Xóa</th>
                                                </tr>
                                            </table>
                                        </div>
                                        <br />
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="control-label col-md-3 col-sm-3">
                                    <h4>Câu hỏi thường gặp</h4>
                                </label>
                                <div class="col-md-9 col-sm-9 ">
                                    <div class="container">
                                        <div align="right" style="margin-bottom:5px;">
                                            <button type="button" name="add_questions" id="add_questions" class="btn btn-primary"
                                                data-toggle="modal" data-target=".question-modal">Thêm câu hỏi</button>
                                            <div class="modal fade question-modal" id="questions_modal" tabindex="-1" role="dialog"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="questionsLabel">Thêm câu hỏi</h4>
                                                            <button type="button" class="close" data-dismiss="modal"><span
                                                                    aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label>Câu hỏi</label>
                                                                <input type="text" id="questions" class="form-control" />
                                                                <span id="error_questions" class="text-danger"></span>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Nội dung</label>
                                                                <textarea id="question_content" class="form-control" rows="8"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <input type="hidden" id="hidden_question_row_id" />
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                                                            <button type="button" name="save_questions" id="save_questions"
                                                                class="btn btn-primary">Thêm</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br />
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="question_data">
                                                <tr>
                                                    <th>Câu hỏi</th>
                                                    <th>Nội dung</th>
                                                    <th>Sửa</th>
                                                    <th>Xóa</th>
                                                </tr>
                                            </table>
                                        </div>
                                        <br />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-9 col-sm-9  offset-md-3">
                            <a href="/admin/listing/{{ $modelName }}" class="btn btn-primary">Cancel</a>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script src="/backend/vendors/bootstrap-toggle/bootstrap-toggle.min.js"></script>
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
        var count = 0;
        var count_question = 0;

        @foreach($record->ingredients()->get() as $index => $ingredient)
        {
            count = {{$index}} + 1;
            output = '<tr id="row_' + count + '">';
            output += '<td>{!! $ingredient->name !!}<input type="hidden" name="hidden_ingredients[]" id="ingredients' + count + '" class="ingredients" value="{!! $ingredient->name !!}" /></td>';
            output += '<td>{{$ingredient->content}}<input type="hidden" name="hidden_product_content[]" id="product_content' + count + '" value="{{$ingredient->content}}" /></td>';
            output += '<td><button type="button" id="' + count + '" name="view_details" class="btn btn-warning view_details" data-toggle="modal"'+
                'data-target=".bs-example-modal-lg">Sửa thành phần</button></td>';
            output += '<td><button type="button" name="remove_details" class="btn btn-danger btn-xs remove_details" id="' + count + '">Xóa thành phần</button></td>';
            output += '</tr>';
            $('#ingredient_data').append(output);
        }
        @endforeach

        $('#add_ingredients').click(function () {
            $('#ingredientsLabel').text('Thêm thành phần');
            $('#ingredients').val('');
            $('#product_content').val('');
            $('#error_ingredients').text('');
            $('#ingredients').css('border-color', '');
            $('#save_ingredients').text('Thêm');
        });

        $('#save_ingredients').click(function () {
            var error_ingredients = '';
            var ingredients = '';
            var product_content = $('#product_content').val();

            if ($('#ingredients').val() == '') {
                error_ingredients = 'Thành phần bắt buộc nhập';
                $('#error_ingredients').text(error_ingredients);
                $('#ingredients').css('border-color', '#cc0000');
                ingredients = '';
            }
            else {
                error_ingredients = '';
                $('#error_ingredients').text(error_ingredients);
                $('#ingredients').css('border-color', '');
                ingredients = $('#ingredients').val();
            }

            if (error_ingredients != '') {
                return false;
            }
            else {
                if ($('#save_ingredients').text() == 'Thêm') {
                    count = count + 1;
                    output = '<tr id="row_' + count + '">';
                    output += '<td>' + ingredients + ' <input type="hidden" name="hidden_ingredients[]" id="ingredients' + count + '" class="ingredients" value="' + ingredients + '" /></td>';
                    output += '<td>' + product_content + ' <input type="hidden" name="hidden_product_content[]" id="product_content' + count + '" value="' + product_content + '" /></td>';
                    output += '<td><button type="button" id="' + count + '" name="view_details" class="btn btn-warning view_details" data-toggle="modal"'+
                        'data-target=".bs-example-modal-lg">Sửa thành phần</button></td>';
                    output += '<td><button type="button" name="remove_details" class="btn btn-danger btn-xs remove_details" id="' + count + '">Xóa thành phần</button></td>';
                    output += '</tr>';
                    $('#ingredient_data').append(output);
                }
                else {
                    var row_id = $('#hidden_row_id').val();
                    output = '<td>' + ingredients + ' <input type="hidden" name="hidden_ingredients[]" id="ingredients' + row_id + '" class="ingredients" value="' + ingredients + '" /></td>';
                    output += '<td>' + product_content + ' <input type="hidden" name="hidden_product_content[]" id="product_content' + row_id + '" value="' + product_content + '" /></td>';
                    output += '<td><button type="button" id="' + row_id + '" name="view_details" class="btn btn-warning view_details" data-toggle="modal"'+
                        'data-target=".bs-example-modal-lg">Sửa thành phần</button></td>';
                    output += '<td><button type="button" name="remove_details" class="btn btn-danger btn-xs remove_details" id="' + row_id + '">Xóa thành phần</button></td>';
                    $('#row_' + row_id + '').html(output);
                }
                $('#ingredients_modal').modal('hide');
            }
        });

        $(document).on('click', '.view_details', function () {
            var row_id = $(this).attr("id");
            var ingredients = $('#ingredients' + row_id + '').val();
            var product_content = $('#product_content' + row_id + '').val();
            $('#ingredients').val(ingredients);
            $('#product_content').val(product_content);
            $('#save_ingredients').text('Sửa');
            $('#hidden_row_id').val(row_id);
            $('#ingredientsLabel').text('Sửa thành phần');
            $('#ingredients_modal').modal('open');
        });

        $(document).on('click', '.remove_details', function () {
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
                    $('#row_' + row_id + '').remove();
                } else {
                    return false;
                }
            });
        });

        // Thêm câu hỏi
        @foreach($record->questions()->get() as $index => $question)
        {
            count_question = {{$index}} + 1;
            output = '<tr id="question_row_' + count_question + '">';
            output += '<td>{!! $question->name !!}<input type="hidden" name="hidden_questions[]" id="questions' + count_question + '" class="questions" value="{!! $question->name !!}" /></td>';
            output += '<td>{!! $question->content !!}<input type="hidden" name="hidden_question_content[]" id="question_content' + count_question + '" value="{!! $question->content !!}" /></td>';
            output += '<td><button type="button" id="' + count_question + '" name="view_question_details" class="btn btn-warning view_question_details" data-toggle="modal"'+
                'data-target=".question-modal">Sửa câu hỏi</button></td>';
            output += '<td><button type="button" name="remove_question_details" class="btn btn-danger btn-xs remove_question_details" id="' + count_question + '">Xóa câu hỏi</button></td>';
            output += '</tr>';
            $('#question_data').append(output);
        }
        @endforeach

        $('#add_questions').click(function () {
            $('#questionsLabel').text('Thêm câu hỏi');
            $('#questions').val('');
            $('#question_content').val('');
            $('#error_questions').text('');
            $('#questions').css('border-color', '');
            $('#save_questions').text('Thêm');
        });

        $('#save_questions').click(function () {
            var error_questions = '';
            var questions = '';
            var question_content = $('#question_content').val();
            
            if ($('#questions').val() == '') {
                error_questions = 'Câu hỏi bắt buộc nhập';
                $('#error_questions').text(error_questions);
                $('#questions').css('border-color', '#cc0000');
                questions = '';
            }
            else {
                error_questions = '';
                $('#error_questions').text(error_questions);
                $('#questions').css('border-color', '');
                questions = $('#questions').val();
            }

            if (error_questions != '') {
                return false;
            }
            else {
                if ($('#save_questions').text() == 'Thêm') {
                    count_question = count_question + 1;
                    output_question = '<tr id="question_row_' + count_question + '">';
                    output_question += '<td>' + questions + ' <input type="hidden" name="hidden_questions[]" id="questions' + count_question + '" class="questions" value="' + questions + '" /></td>';
                    output_question += '<td>' + question_content + ' <input type="hidden" name="hidden_question_content[]" id="question_content' + count_question + '" value="' + question_content + '"/></td>';
                    output_question += '<td><button type="button" id="' + count_question + '" name="view_question_details" class="btn btn-warning view_question_details" data-toggle="modal"'+
                        'data-target=".question-modal">Sửa câu hỏi</button></td>';
                    output_question += '<td><button type="button" name="remove_question_details" class="btn btn-danger btn-xs remove_question_details" id="' + count_question + '">Xóa câu hỏi</button></td>';
                    output_question += '</tr>';
                    $('#question_data').append(output_question);
                }
                else {
                    var row_id = $('#hidden_question_row_id').val();
                    output_question = '<td>' + questions + ' <input type="hidden" name="hidden_questions[]" id="questions' + row_id + '" class="questions" value="' + questions + '" /></td>';
                    output_question += '<td>' + question_content + ' <input type="hidden" name="hidden_question_content[]" id="question_content' + row_id + '" value="' + question_content + '" /></td>';
                    output_question += '<td><button type="button" id="' + row_id + '" name="view_question_details" class="btn btn-warning view_question_details" data-toggle="modal"'+
                        'data-target=".question-modal">Sửa câu hỏi</button></td>';
                    output_question += '<td><button type="button" name="remove_question_details" class="btn btn-danger btn-xs remove_question_details" id="' + row_id + '">Xóa câu hỏi</button></td>';
                    $('#question_row_' + row_id + '').html(output_question);
                }
                $('#questions_modal').modal('hide');
            }
        });

        $(document).on('click', '.view_question_details', function () {
            var row_id = $(this).attr("id");
            var questions = $('#questions' + row_id + '').val();
            var question_content = $('#question_content' + row_id + '').val();
            $('#questions').val(questions);
            $('#question_content').val(question_content);
            $('#save_questions').text('Sửa');
            $('#hidden_question_row_id').val(row_id);
            $('#questionsLabel').text('Sửa câu hỏi');
            $('#questions_modal').modal('open');
        });

        $(document).on('click', '.remove_question_details', function () {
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
                    $('#question_row_' + row_id + '').remove();
                } else {
                    return false;
                }
            });
        });
    });
</script>
@endsection

@yield('custom-scripts-product')