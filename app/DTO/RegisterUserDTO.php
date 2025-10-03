<?php
namespace App\DTO;

class RegisterUserDTO
{
   
    public string $username;
    public ?string $terminal_id;
    public ?string $city_terminal;
    public string $cnic_no;
    public ?string $email;
    public string $password;
    public string $phone_no;
    public string $gender;
    public string $type;

    public static function fromArray(array $data): self{
        $dto = new self();
        $dto->username =    $data['username'];
        $dto->terminal_id =    $data['terminal_id'] ?? null;
        $dto->city_terminal =    $data['city_terminal'] ?? null;
         $dto->cnic_no =    $data['cnic_no'];
         $dto->email =    $data['email'] ?? null;
         $dto->password =    $data['password'];
           $dto->phone_no =  $data['phone_no'];
          $dto->gender =   $data['gender'];
          $dto->type =   $data['type'];
        return $dto;
    }
    
    public  function toArray(): array{
        return [
            'username'        => $this->username,
            'terminal_id'        => $this->terminal_id,
            'city_terminal'        => $this->city_terminal,
            'cnic_no'         => $this->cnic_no,
            'email'           => $this->email,
            'password'        => $this->password,
            'phone_no'        => $this->phone_no,
            'gender'          => $this->gender,
            'type'            => $this->type,
        ];
    }
}
