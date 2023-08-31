<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AbstractModel extends Model
{
    public static $disableEntityAuto = false;

    public static function boot()
    {
        parent::boot();
        if(self::$disableEntityAuto) return;
        self::creating(function ($model) {
            $model->created_at = (new \DateTime());
            $user = Auth::user();
            if ($user) {
                $model->created_by_user = $user->id;
            }
        });

        self::updating(function ($model) {
            $model->updated_at = (new \DateTime());
            $user = Auth::user();
            if ($user) {
                $model->updated_by_user = $user->id;

            }
        });
    }
}