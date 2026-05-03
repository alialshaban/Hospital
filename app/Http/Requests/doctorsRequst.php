<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class doctorsRequst extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'name'=>'required|max:50 |string|alpha',
            'phone'=>['required','regex:/^[0-9]{10}$/ ',Rule::unique('doctors','phone')->ignore(request()->route('id'))] ,
            'room'=>'required|regex:/^[1-9]{1}$/ '
        ];
    }
    public function messages()
    {
        return[
            'name.required'=>'الحقل مطلوب ',
            'name.max'=>'يجب الاسم ان لايتجاوز 50 محرف',
            'name.string'=>'يجب ان يكون الاسم نص',
            'name.alpha'=>'يجب ان لايحوي على ارقام او رموز',


            'phone.unique'=>' الرقم موجود بل فعل ',
            'phone.required'=>' ادخل رقم الهاتف الحقل مطلوب ',
            'phone.regex'=>'ادخل رقم هاتف صحيح',
            
            'room.required'=>'ادخل رقم الغرفة',
            'room.max'=>'اخر عرفة رقم 9',
            'room.min'=>'اقل غرفة رقم 1',
            'room.regex'=>'  لايوجد غرفة بهاذا الرقم الغرف بين 1 و9'
        ];
    }

}
