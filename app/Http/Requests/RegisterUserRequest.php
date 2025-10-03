<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;
class RegisterUserRequest extends FormRequest
{
    public function rules(): array
    {
        // $id = $this->route('user');

        $rules = [
            'username'              => 'required|string|max:255',
            'gender'                => 'required|in:male,female',
            'type'                  => 'required',
        ];
        
        if ($this->input('type') === 'admin_user') {
            $rules['city_terminal'] = ['required', 'string'];
        } else {
            $rules['city_terminal'] = ['nullable', 'string'];
        }
        
        if ($this->isMethod('post')) {
           $rules = [
                'cnic_no'  => 'required|string|max:15|unique:users,cnic_no,',
                'email'    => 'nullable|email|unique:users,email,',
                'phone_no' => 'required|string|max:15|unique:users,phone_no,',
                'password' => 'required|string|min:6',
                ];
        }
        
        if ($this->isMethod('put')) {
            $route_id = $this->route('id');
            $id = base64_decode($route_id,true);
            $user = User::find($id);
            if(!$user){
                 $rules = [
                'cnic_no'  => 'required|string|max:15|unique:users,cnic_no,',
                'email'    => 'nullable|email|unique:users,email,',
                'phone_no' => 'required|string|max:15|unique:users,phone_no,',
                ];
            }else{
                $userId = $user->id;
                
                $rules['cnic_no'] =['required', 'string', 'max:15',
                            Rule::unique('users', 'cnic_no')->ignore($userId)
                        ];
                $rules['email'] =['nullable', 'email',
                            Rule::unique('users', 'email')->ignore($userId)
                        ];
                
                 $rules['phone_no'] = ['required', 'string', 'max:15',
                                    Rule::unique('users', 'phone_no')->ignore($userId)
                                ];
                   
            }
            
        }
        
        return $rules;
        
    }

    public function authorize(): bool
    {
        return true;
    }
}
