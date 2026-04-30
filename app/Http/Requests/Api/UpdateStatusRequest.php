<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
{
    public function authorize()
    {
        // Hanya staff/owner yang bisa mengubah status
        /** @var \App\Models\User $user */
        $user = $this->user();
        
        return $user && $user->hasAnyRole(['staff', 'owner']);
    }

    public function rules()
    {
        return [
            'status' => 'required|in:confirmed,cooking,ready,completed,cancelled'
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'Status wajib diisi',
            'status.in' => 'Status tidak valid',
        ];
    }
}
