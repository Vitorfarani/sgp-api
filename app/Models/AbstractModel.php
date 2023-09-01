<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class AbstractModel extends Model
{
    use SoftDeletes;
    public static $disableEntityAuto = false;

    protected $dates = ['deleted_at', 'created_at', 'updated_at'];

    public static function boot()
    {
        parent::boot();
        if(self::$disableEntityAuto) return;
        self::creating(function ($model) {
            $model->created_at = (new \DateTime());
            $user = Auth::user();
            if ($user) {
                $model->created_by = $user->id;
            }
        });

        self::updating(function ($model) {
            $model->updated_at = (new \DateTime());
            $user = Auth::user();
            if ($user) {
                $model->updated_by = $user->id;

            }
        });
    }

    public function getWithPaginate(array $filtros)
    {
        $query = $this;
        $perPage = $filtros['perPage'];

        if (isset($filtros['orderBy'])) {
            $orderBy = explode(':', $filtros['orderBy']);
            $coluna = $orderBy[0];
            $direcao = isset($orderBy[1]) && strtolower($orderBy[1]) === 'desc' ? 'desc' : 'asc';
            $query->orderBy($coluna, $direcao);
        }

        return $query->paginate($perPage);
    }
    public function applySearch(array $filtros, $fieldsSearchs = ['nome'])
    {
        if (isset($filtros['search']) && !empty($filtros['search']) && !empty($fieldsSearchs)) {
            $this->where($fieldsSearchs[0], 'like', '%' . $filtros['search'] . '%');
                foreach ($fieldsSearchs as $key => $fields) {
                    if($key === 0) continue;
                    $this->orWhere($fields, 'like', '%' . $filtros['search'] . '%');
                }
        }
        return $this;
    }
}