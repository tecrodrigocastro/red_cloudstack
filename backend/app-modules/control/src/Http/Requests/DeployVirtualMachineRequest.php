<?php

declare(strict_types=1);

namespace Modules\Control\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class DeployVirtualMachineRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'zone_id' => ['required', 'string'],
            'service_offering_id' => ['required', 'string'],
            'template_id' => ['nullable', 'string'],
            'name' => ['nullable', 'string', 'max:63'],
        ];
    }
}
