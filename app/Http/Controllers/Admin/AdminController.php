<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function index() {
        return view('admin.login');
    }

    public function login(Request $request) {
        // Kiểm tra dữ liệu nhập vào
        $rules = [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ];
        $messages = [
            'email.required' => 'Email là trường bắt buộc',
            'email.email' => 'Email không đúng định dạng',
            'password.required' => 'Mật khẩu là trường bắt buộc',
            'password.min' => 'Mật khẩu phải chứa ít nhất 6 ký tự',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
 
        if ($validator->fails()) {
            // Điều kiện dữ liệu không hợp lệ sẽ chuyển về trang đăng nhập và thông báo lỗi
            return redirect('admin/login')->withErrors($validator)->withInput();
        } else {
            if (Auth::guard('admin')->attempt([
                'email' => $request->input('email'),
                'password' => $request->input('password')
            ])) {
                return redirect()->route('admin.dashboard');
            }

            Session::flash('error', 'Email hoặc Password không đúng');
            return redirect()->back();
        }
    }

    public function dashboard() {
        $user = Auth::guard('admin')->user();
        return view('admin.dashboard', ['user' => $user, 'title' => 'Dashboard']);
    }

    public function logout() {
        Auth::guard('admin')->logout();
        return redirect('admin/login');
    }
}
