<?php

namespace App;

use Image;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Upload user image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function UserImageUpload($img_location, $mobile, $img_ext)
    {
        $filename  = $mobile.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;
        if (!file_exists('images/user/small/')) {
            mkdir('images/user/small/', 0777, true);
        }
        $path2 = 'images/user/small/' . $filename;
        Image::make($img_location)->resize(400,400)->save($path2);
        return asset($path2);
    }
}
