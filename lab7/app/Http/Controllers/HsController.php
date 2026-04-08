<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HsController extends Controller
{
    public function hs()
    {
        return view('nhaphs');
    }

    public function hs_store(Request $request)
    {
        $request->validate([
            'hoten'     => 'required|min:3|max:20',
            'tuoi'      => 'required|integer|min:16|max:100',
            'ngaysinh'  => 'required|date',
        ], [
            'hoten.required'    => 'Họ tên không được để trống.',
            'hoten.min'         => 'Họ tên phải ít nhất 3 ký tự.',
            'hoten.max'         => 'Họ tên không quá 20 ký tự.',
            'tuoi.required'     => 'Tuổi không được để trống.',
            'tuoi.integer'      => 'Tuổi phải là số nguyên.',
            'tuoi.min'          => 'Tuổi phải từ 16 trở lên.',
            'tuoi.max'          => 'Tuổi không được quá 100.',
            'ngaysinh.required' => 'Ngày sinh không được để trống.',
            'ngaysinh.date'     => 'Ngày sinh không đúng định dạng.',
        ]);

        return back()->with('success', 'Nhập học sinh thành công!');
    }
}
