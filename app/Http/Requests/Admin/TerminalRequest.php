<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Admin\Terminal;
use Illuminate\Validation\Rule;
class TerminalRequest extends FormRequest
{
   public function rules(): array{
        $encodedId = $this->route('terminal'); // Expected: base64 encoded string
        $id = base64_decode($encodedId, true); // safe decode
    
     
        return [
            'city_name' => [ 'required', 'string', 'max:255'],
            'to_city_name' => [ 'required', 'string', 'max:255'],
                // Rule::unique('terminals', 'terminal_name')->ignore($id),
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
