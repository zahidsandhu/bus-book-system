<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserLoginResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if($this->type === 'user'){
            return [
                'status' => 'success',
                    'user' => [
                            'id' => $this->id,
                            'type' => $this->type  ?? null,
                            'userName' => $this->username  ?? null,
                            'email' => $this->email  ?? null,
                            'email_verified_at' => $this->email_verified_at  ?? null,
                            'cnic_no' => $this->cnic_no  ?? null,
                            'phone_no' => $this->phone_no  ?? null,
                            'phone_verified_at' => $this->phone_verified_at  ?? null,
                            'gender' => $this->gender  ?? null,
                            'refer_id' => $this->refer_id  ?? null,
                        ],
                        'token' => $this->when(isset($this->token), $this->token),
                    ];
        }
        return [];
    }
}
