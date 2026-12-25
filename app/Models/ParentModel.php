<?php

namespace App\Models;

use CodeIgniter\Model;
use Ramsey\Uuid\Uuid;

class ParentModel extends Model
{
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = false;
    protected $beforeInsert = ['generateUUID'];

    protected function generateUUID(array $data)
    {
        // Jangan overwrite jika id sudah diberikan
        if (empty($data['data']['id'])) {
            $data['data']['id'] = Uuid::uuid7()->toString();
        }

        return $data;
    }

    public function is_exist($id=0){
        $res = $this->select("id")
            ->where("id", $id)
            ->first();
        if ($res) return true;
        return false;
    }


    public function saveFormData($saveData){
        if (!isset($saveData['id']) || !$saveData['id']){
            $this->insert($saveData);
        } else{
            $id = $saveData['id'];
            unset($saveData['id']);
            $this->set($saveData)
                ->where("id", $id)
                ->update();
        }

        if ($this->errors()) return false;
        return true;
    }
}