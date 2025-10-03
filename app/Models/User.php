<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Admin\Terminal;
use App\Models\Admin\TerminalStop;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'terminal_id',
        'city_terminal',
        'cnic_no',
        'email',
        'password',
        'phone_no',
        'gender',
        'type',
        'status',
        'term_condation',
        'refer_id',
        'refer_by',
    ];
    
    protected static function booted(){
        // create refral id start
        static::creating(function ($user) {
            $user->refer_id = self::generateReferId();
        });
        // create refral id end
        // create verify email code start
        static::creating(function ($user) {
            $user->email_verified_code = self::generateEmailCode();
        });
        // create verify email code end
         
        // create verify mobile code start
        static::creating(function ($user) {
            $user->phone_verified_code = self::generateMobileCode();
        });
        // create verify mobile code end
    }
    // create refral id start
    protected static function generateReferId(): string{
        // 3 Random capital letters
        $prefix = Str::upper(Str::random(3)); // e.g. "XKF"
        // Current hour-minute-second
        $timestamp = now()->format('His'); // e.g. 142509
        return $prefix . $timestamp; // e.g. "XKF142509"
    }
    // create refral id end
    // create verify email code start
    protected static function generateEmailCode(): string{
        // Current hour-minute-second
        $timestamp = now()->format('His'); // e.g. 142509
        return  'e'.$timestamp; 
    }
    // create verify email code end
    
    // create verify mobile code start
    protected static function generateMobileCode(): string{
        // Current hour-minute-second
        $timestamp = now()->format('His'); // e.g. 142509
        return  'm'.$timestamp; 
    }
    // create verify mobile code end
    
    protected function setEmailAttribute($value){
        $this->attributes['email'] = strtolower($value);
    }
    protected function setTypeAttribute($value){
        $this->attributes['type'] = base64_decode($value);
    }
    protected function setPasswordAttribute($value){
        $this->attributes['password'] = base64_encode($value);
    }
    protected function getPasswordAttribute($value){ 
       return  base64_decode($value);
    } 
    
    public function terminal(){
        return $this->belongsTo(Terminal::class);
    }
    public function terminalStop(){
        return $this->belongsTo(TerminalStop::class,'city_terminal','id')->where('status',1);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
     
     
     
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
        ];
    }
}
