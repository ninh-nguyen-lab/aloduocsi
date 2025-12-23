<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreatingController extends Controller
{
    public function create(Request $request, $modelName) {
        $user = Auth::guard('admin')->user();
        $model = 'App\Models\\'.ucfirst($modelName);
        $model = new $model;
        $configs = $model->editingConfigs();
        $dropdown_list = [];
        foreach($configs as $config) {
            if(!empty($config['dropdown_list'])) {
                $model_dropdown = 'App\Models\\'.$config['dropdown_list']['model'];
                $dropdown_list = array_merge($dropdown_list, [$config['dropdown_list']['name'] => $model_dropdown::orderbyDesc('id')->get()]);
            }
        }

        $settingView = array_merge([
            'user'      => $user,
            'modelName' => $modelName,
            'title'     => "Tạo mới " . $model->title,
            'configs'   => $configs,
        ], $dropdown_list);
        if (strtolower($modelName) == "product") {
            return view('admin.products.create', $settingView);
        }
        return view('admin.creating', $settingView);
    }

    public function store(Request $request, $modelName) {
        $model = 'App\Models\\'.ucfirst($modelName);
        $model = new $model;
        $configs = $model->editingConfigs();
        $model_name = strtolower($modelName);
        $rules = [];
        $messages = [];
        $modalField = [];
        $modelImages = null;

        foreach($configs as $config) {
            if(!empty($config['validate'])) {
                $rules = array_merge($config['validate'], $rules);
            }
            if(!empty($config['message_validate'])) {
                $messages = array_merge($config['message_validate'], $messages);
            }
        }
        $request->validate($rules, $messages);
        foreach($configs as $config) {
            if(!empty($config['editing']) && $config['editing'] == true) {
                switch ($config['type']) {
                    case 'image':
                        if($request->hasFile($config['field'])) {
                            $image = $request->file($config['field']);
                            $name =  time() .'-'. $image->getClientOriginalName();

                            $imageStream = Image::make($image)->stream($image->extension(), 100);
                            Storage::disk()->put($model_name . '/' . $name , $imageStream);

                            if(!empty($model->resize)) {
                                $this->imgResize($image, $name, $model_name, $model->resize);
                            }

                            $model->{$config['field']} = '/storage/'. $model_name . '/' . $name;
                        }
                        break;
                    case 'images':
                        $modelImages = $config['model_images'];
                        // lưu vào table images
                        break;
                    case 'status':
                        if(!empty($request->input($config['field']))) {
                            $model->{$config['field']} = 2;
                        } else {
                            $model->{$config['field']} = 1;
                        }
                        break;
                    case 'checkboxes':
                        if(!empty($request->input($config['field']))) {
                            $model->{$config['field']} = $request->input($config['field']);
                        } else {
                            $model->{$config['field']} = 1;
                        }
                        break;
                    case 'modal':
                        if($model_name != "product") {
                            $confifDetail = [
                                'field_name' => $config['field'],
                                'model_name' => $config['model']
                            ];

                            array_push($modalField, $confifDetail);
                            // lưu vào table ingredients
                        }
                        break;
                    case 'slug':
                            if(!empty($request->input('headline'))) {
                                $model->{$config['field']} = Str::slug($request->input('headline'), '-');
                            } else {
                                $model->{$config['field']} = Str::slug($request->input('name'), '-');
                            }
                        break;
                    case 'dropdownListMenu':
                            if($config['field'] == "m_id") {
                                $menu = Menu::find($request->input($config['field']));
                                $model->m_slug = $menu->slug;
                            }
                            $model->{$config['field']} = $request->input($config['field']);
                        break;
                    default:
                            $model->{$config['field']} = $request->input($config['field']);
                        break;
                }
            }
        }
        $model->save();

        // Lưu hình ảnh liên quan
        if ($request->hasFile('images')) {
            $this->saveImages($request->images, $modelImages, $model->id);
        }

        if(!empty($modalField) && $model_name != "product") {
            foreach($modalField as $modalItem)
            {
                $hiddenField = "hidden_" . $modalItem['field_name'];
                $hiddenContentField = "hidden_" . $modalItem['field_name'] . "_content";

                if (!empty($request->$hiddenField)) {
                    $this->saveModal($request->$hiddenField, $request->$hiddenContentField, $modalItem['model_name'], $model->id, 's_id');
                }
            }
        }
        // Lưu thành phần sản phẩm
        if (!empty($request->hidden_ingredients)) {
            $this->saveModal($request->hidden_ingredients, $request->hidden_product_content, 'Ingredient', $model->id, 'p_id');
        }
        
        // Lưu câu hỏi sản phẩm
        if (!empty($request->hidden_questions)) {
            $this->saveModal($request->hidden_questions, $request->hidden_question_content, 'Question', $model->id, 'p_id');
        }
        $message = "Tạo " . $model->title . " thành công";
        return redirect('/admin/listing/'. $modelName)->with('success', $message);
    }

    public function saveImages($data, $modelImages, $model_id)
    {
        $model = 'App\Models\\'.ucfirst($modelImages['model']);
        // duyệt từng ảnh và thực hiện lưu
        foreach ($data as $index => $file) {
            $name =  time() .'-'. $file->getClientOriginalName();
                            
            $imageStream = Image::make($file)->stream($file->extension(), 100);
            Storage::disk()->put($modelImages['store_as'] . '/' . $name , $imageStream);
            // Tạo đối tưọng HinhAnh
            $hinhAnh = new $model;
            $hinhAnh->{$modelImages['foreign_id']} = $model_id;
            $hinhAnh->stt = ($index + 1);
            $hinhAnh->name = $name;
            $hinhAnh->save();
        }
    }
    
    /**
     * Image resize
     */
    public function imgResize($image, $name, $modelName, $size = null)
    {
        if(!empty($size)) {
            foreach($size as $item) {
                $imageStream = Image::make($image)->resize($item['width'], $item['height'])->stream($image->extension(), 100);
                Storage::disk()->put($modelName . '/' . $item['name'] . '/' . $name , $imageStream, 'public');
            }
        }
    }
    
    public function saveModal($data, $field_content, $modelName, $id, $parent_id)
    {
        $model = 'App\Models\\'.ucfirst($modelName);
        // duyệt từng item và thực hiện lưu
        foreach ($data as $index => $value) {
            // Tạo đối tưọng thành phần
            $valueModal = new $model;
            $valueModal->$parent_id = $id;
            $valueModal->stt = ($index + 1);
            $valueModal->name = $value;
            $valueModal->content = $this->htmlToPlainText($field_content[$index]);
            $valueModal->save();
        }
    }

    function htmlToPlainText($str){
        $str = str_replace('&nbsp;', ' ', $str);
        $str = html_entity_decode($str, ENT_QUOTES | ENT_COMPAT , 'UTF-8');
        $str = html_entity_decode($str, ENT_HTML5, 'UTF-8');
        $str = html_entity_decode($str);
        $str = htmlspecialchars_decode($str);
        $str = strip_tags($str);
        $str = preg_replace('/\s+/', ' ', trim($str));

        return $str;
    }
}
