<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id'            => 'nullable|integer|exists:lessons,id',
            'category'      => 'required', // Có thể là ID (int) hoặc Tên danh mục (string)
            'title'         => 'required|string|max:255',
            'summary'       => 'nullable|string',
            'content_text'  => 'required|string',
            'order_index'   => 'integer',
            'files'         => 'nullable|array',
            'files.*'       => 'file|mimes:pdf,doc,docx,mp4,ppt,pptx|max:51200', // Max 50MB
            'media_ids'     => 'nullable|array', // Danh sách ID media đã có sẵn
            'media_ids.*'   => 'exists:media_assets,id',
        ];
    }
}
