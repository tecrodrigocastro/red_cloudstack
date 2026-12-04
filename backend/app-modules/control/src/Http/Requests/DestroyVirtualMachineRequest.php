<?php

declare(strict_types=1);

namespace Modules\Control\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class DestroyVirtualMachineRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'confirm' => ['required', 'accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'confirm.required' => 'Confirme com confirm:true para destruir a VM.',
            'confirm.accepted' => 'Confirme com confirm:true para destruir a VM.',
        ];
    }
}
