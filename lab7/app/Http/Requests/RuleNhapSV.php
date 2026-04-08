<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RuleNhapSV extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'masv'      => 'required|min:5|max:10',
            'hoten'     => 'required|min:3|max:20',
            'tuoi'      => 'required|integer|min:16|max:100',
            'ngaysinh'  => 'required|date',
            'cmnd'      => ['required', 'regex:/^\d{9}$/'],
            'email'     => 'required|email',
        ];
    }

    public function messages(): array
    {
        return [
            'masv.required'     => 'Mã sinh viên không được để trống.',
            'masv.min'          => 'Mã sinh viên phải ít nhất 5 ký tự.',
            'masv.max'          => 'Mã sinh viên không quá 10 ký tự.',
            'hoten.required'    => 'Họ tên không được để trống.',
            'hoten.min'         => 'Họ tên phải ít nhất 3 ký tự.',
            'hoten.max'         => 'Họ tên không quá 20 ký tự.',
            'tuoi.required'     => 'Tuổi không được để trống.',
            'tuoi.integer'      => 'Tuổi phải là số nguyên.',
            'tuoi.min'          => 'Tuổi phải từ 16 trở lên.',
            'tuoi.max'          => 'Tuổi không được quá 100.',
            'ngaysinh.required' => 'Ngày sinh không được để trống.',
            'ngaysinh.date'     => 'Ngày sinh không đúng định dạng.',
            'cmnd.required'     => 'CMND không được để trống.',
            'cmnd.regex'        => 'CMND phải đúng 9 chữ số.',
            'email.required'    => 'Email không được để trống.',
            'email.email'       => 'Email không đúng định dạng.',
        ];
    }

    public function attributes(): array
    {
        return [
            'masv'      => 'Mã sinh viên',
            'hoten'     => 'Họ tên',
            'tuoi'      => 'Tuổi',
            'ngaysinh'  => 'Ngày sinh',
            'cmnd'      => 'CMND',
            'email'     => 'Email',
        ];
    }
}
