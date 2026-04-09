<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use PragmaRX\Google2FA\Google2FA;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $google2fa;


    // =============================================
    // RELATIONS
    // =============================================

    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function studentGrades()
    {
        return $this->hasMany(StudentGrade::class);
    }

    public function surveyResponses()
    {
        return $this->hasMany(SurveyResponse::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // =============================================
    // HELPERS
    // =============================================

    public function isStudent(): bool
    {
        return $this->hasRole('student');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }


        /**
     * Relation avec les transactions
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Relation avec l'affilié
     */
    public function affiliate()
    {
        return $this->hasOne(Affiliate::class);
    }

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->google2fa = new Google2FA();
    }

    public function enableTwoFactor()
    {
        $secret = $this->google2fa->generateSecretKey();
        $this->two_factor_secret = $secret;
        $this->two_factor_enabled = true;
        $this->save();
        
        return $secret;
    }

    public function disableTwoFactor()
    {
        $this->two_factor_secret = null;
        $this->two_factor_recovery_codes = null;
        $this->two_factor_confirmed_at = null;
        $this->two_factor_enabled = false;
        $this->save();
    }

    public function verifyTwoFactor($code)
    {
        if (!$this->two_factor_enabled || !$this->two_factor_secret) {
            return true;
        }
        
        return $this->google2fa->verifyKey($this->two_factor_secret, $code);
    }

    public function getTwoFactorQrCode()
    {
        if (!$this->two_factor_secret) {
            return null;
        }
        
        return $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $this->email,
            $this->two_factor_secret
        );
    }


}