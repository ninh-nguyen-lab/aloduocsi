<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EditingController extends Controller
{
    public function edit($modelName, $id) {
        $user = Auth::guard('admin')->user();
        $model = 'App\Models\\'.ucfirst($modelName);
        $model = new $model;
        $configs = $model->editingConfigs();
        $record = $model::where(['id' => $id])->firstOrFail();
        $model_name = strtolower($modelName);
        $dropdown_list = [];
        foreach($configs as $config) {
            if(!empty($config['dropdown_list'])) {
                $model_dropdown = 'App\Models\\'.$config['dropdown_list']['model'];
                $dropdown_list = array_merge($dropdown_list, [$config['dropdown_list']['name'] => $model_dropdown::orderbyDesc('id')->get()]);
            }
        }

        $settingView = array_merge([
            'user'          => $user,
            'modelName'     => $modelName,
            'title'         => (!empty($record->headline)) ? $record->headline : $record->name,
            'configs'       => $configs,
            'record'        => $record,
        ], $dropdown_list);
        if ($model_name == "product") {
            return view('admin.products.edit', $settingView);
        }
        return view('admin.editing', $settingView);
    }

    public function update(Request $request, $modelName, $id) {
        $model = 'App\Models\\'.ucfirst($modelName);
        $model = new $model;
        $configs = $model->editingConfigs();
        $model_name = strtolower($modelName);
        $rules = [];
        $messages = [];

        foreach($configs as $config) {
            if(!empty($config['validate'])) {
                if($config['type'] == "image" || $config['type'] == "favicon") {
                    $config['validate'] = str_replace("required|","",$config['validate']);
                }
                $config['validate'] = str_replace("|unique:".$this->trimplural($model_name),"",$config['validate']);
                $rules = array_merge($config['validate'], $rules);
            }
            if(!empty($config['message_validate'])) {
                $messages = array_merge($config['message_validate'], $messages);
            }
        }

        $request->validate($rules, $messages);
        $record = $model::whereId($id)->first();

        foreach($configs as $config) {
            if(!empty($config['editing']) && $config['editing'] == true) {
                switch ($config['type']) {
                    case 'favicon':
                        if($request->hasFile($config['field'])) {
                            Storage::delete(str_replace("storage", "public", $record[$config['field']]));
                            $image = $request->file($config['field']);
                            $name = $image->getClientOriginalName();
                            $path = $image->storeAs(
                                'public/' . $model_name, $name
                            );
                            $record->{$config['field']} = '/'.str_replace("public", "storage", $path);
                        }
                        break;
                    case 'image':
                        if($request->hasFile($config['field'])) {
                            Storage::delete(str_replace("storage", "", $record[$config['field']]));
                            $image = $request->file($config['field']);
                            $name =  time() .'-'. $image->getClientOriginalName();
                            $imageStream = Image::make($image)->stream($image->extension(), 100);

                            Storage::disk()->put($model_name . '/' . $name , $imageStream);

                            if(!empty($model->resize)) {
                                $this->imgResize($image, $name, $model_name, $record[$config['field']], $model->resize);
                            }

                            $record->{$config['field']} = '/storage/'. $model_name . '/' . $name;
                        }
                        break;
                    case 'images':
                        // Lưu hình ảnh liên quan
                        if ($request->hasFile('images')) {
                            $this->saveImages($request->images, $config['model_images'], $record->id, $record->images()->get());
                        }
                        break;
                    case 'status':
                        if(!empty($request->input($config['field']))) {
                            $record->{$config['field']} = 2;
                        } else {
                            $record->{$config['field']} = 1;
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
                            if($model_name == "product") {
                                // DELETE các dòng liên quan trong table `ingredients`
                                foreach ($record->ingredients()->get() as $key => $ingredient) {
                                    $ingredient->where(['p_id' => $ingredient->p_id, 'stt' => $key + 1])->delete();
                                }
                                // Lưu thành phần sản phẩm
                                if (!empty($request->hidden_ingredients)) {
                                    $this->saveModal($request->hidden_ingredients, $request->hidden_product_content, "Ingredient", $record->id);
                                }
                                // DELETE các dòng liên quan trong table `questions`
                                foreach ($record->questions()->get() as $key_question => $question) {
                                    $question->where(['p_id' => $question->p_id, 'stt' => $key_question + 1])->delete();
                                }
                                // Lưu câu hỏi sản phẩm
                                if (!empty($request->hidden_questions)) {
                                    $this->saveModal($request->hidden_questions, $request->hidden_question_content, "Question", $record->id);
                                }
                            } else {
                                // DELETE các dòng liên quan trong table
                                foreach ($record->{$config['field']}()->get() as $key => $modal_item) {
                                    $modal_item->where(['s_id' => $modal_item->s_id, 'stt' => $key + 1])->delete();
                                }

                                $hiddenField = "hidden_" . $config['field'];
                                $hiddenContentField = "hidden_" . $config['field'] . "_content";

                                if (!empty($request->$hiddenField)) {
                                    $this->saveModal($request->$hiddenField, $request->$hiddenContentField, $config['model'], $record->id, 's_id');
                                }
                            } 
                            
                        break;
                    case 'slug':
                            if(!empty($request->input('headline'))) {
                                $record->{$config['field']} = Str::slug($request->input('headline'), '-');
                            } else {
                                $record->{$config['field']} = Str::slug($request->input('name'), '-');
                            }
                        break;
                    case 'dropdownListMenu':
                            if($config['field'] == "m_id") {
                                $menu = Menu::find($request->input($config['field']));
                                $record->m_slug = $menu->slug;
                            }
                            $record->{$config['field']} = $request->input($config['field']);
                        break;
                    default:
                            $record->{$config['field']} = $request->input($config['field']);
                        break;
                }
            }
        }
        $record->save();

        $message = "Cập nhật " . $model->title . " thành công";
        if ($model_name == 'config') {
            return redirect('/admin/editing/'. $modelName. '/1')->with('success', $message);
        }
        return redirect('/admin/listing/'. $modelName)->with('success', $message);
    }
    
    public function saveImages($data, $modelImages, $model_id, $record_images)
    {
        $model = 'App\Models\\'.ucfirst($modelImages['model']);
        // DELETE các dòng liên quan trong table `HinhAnh`
        foreach ($record_images as $hinhAnh) {
            // Xóa hình cũ để tránh rác
            Storage::delete('/'.$modelImages['store_as'].'/' . $hinhAnh->name);
            // Xóa record
            $hinhAnh->delete();
        }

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

    public function imgResize($image, $name, $modelName, $thumb, $size = null)
    {
        if(!empty($size)) {
            foreach($size as $item) {
                Storage::delete(str_replace("storage/". $modelName , $modelName."/". $item['name'], $thumb));
                $imageStream = Image::make($image)->resize($item['width'], $item['height'])->stream($image->extension(), 100);
                Storage::disk()->put($modelName . '/' . $item['name'] . '/' . $name , $imageStream, 'public');
            }
        }
    }

    public function saveModal($data, $field_content, $modelName, $id, $parent_id = "p_id")
    {
        $model = 'App\Models\\'.ucfirst($modelName);
        // duyệt từng item và thực hiện lưu
        foreach ($data as $index => $value) {
            // Tạo đối tưọng thành phần
            $valueModal = new $model;
            $valueModal->{$parent_id} = $id;
            $valueModal->stt = ($index + 1);
            $valueModal->name = $value;
            $valueModal->content = $this->htmlToPlainText($field_content[$index]);
            $valueModal->save();
        }
    }

    public function changeStatus(Request $request, $modelName)
    {
        $model = 'App\Models\\'.ucfirst($modelName);
        $model = new $model;
        $record = $model::whereId($request->record_id)->first();
        $status_field = $request->status_field;
        $record->$status_field = $request->status;
        $record->save();
  
        return response()->json(['success'=>'Cập nhật trạng thái thành công.']);
    }

    public function destroy($modelName, $id)
    {
        $model = 'App\Models\\'.ucfirst($modelName);
        $model = new $model;
        $record = $model::whereId($id)->first();
        // Nếu tìm thấy được sản phẩm thì tiến hành thao tác DELETE
        if (empty($record) == false) {
            // DELETE các dòng liên quan trong table `HinhAnh` 
            if(method_exists(get_class($record), "images")) {
                $store_as = strtolower($modelName) . "s";
                if(strtolower($modelName) == "product") {
                    $store_as = "photos";
                }
                foreach ($record->images()->get() as $hinhAnh) {
                    // Xóa hình cũ để tránh rác 
                    Storage::delete('public/'.$store_as.'/' . $hinhAnh->name);

                    // Xóa record 
                    $hinhAnh->delete();
                }
            }
            if(empty($record->image)) {
                $record->image = $record->avatar;
            }
            // Xóa hình cũ để tránh rác
            Storage::delete(str_replace("storage", "public", $record->image));
        }
        $record->delete();

        // Điều hướng về trang index
        $message = "Xóa " . $model->title . " thành công";
        return redirect('/admin/listing/'. $modelName)->with('error', $message);
    }

    function trimplural($string){
        $plural_end='y';
        $replace_singular='ies';
        if(substr($string, -1) == $plural_end) {
              $string = substr($string, 0,strlen($string)-1). $replace_singular;
        }

        $plural_end='s';
        $replace_singular='s';

        if( !(substr($string, -1) == $plural_end) && !(substr($string, -2) == 'ss') ) {    
            $string = $string. $replace_singular;
        }
        return $string;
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
