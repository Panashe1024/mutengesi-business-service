<?php
namespace App\Models;

use CodeIgniter\Model;

class BranchModel extends Model
{
    protected $table            = 'branches';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['company_id', 'name', 'location', 'operation_mode', 'is_online', 'sync_status'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'company_id' => 'required|numeric',
        'name' => 'required|min_length[3]|max_length[255]',
        'operation_mode' => 'required|in_list[online,offline,partial,partial_offline]'
    ];

    public function getBranchesByCompany($companyId)
    {
        return $this->where('company_id', $companyId)->findAll();
    }

    public function updateSyncStatus($branchId, $status)
    {
        return $this->update($branchId, ['sync_status' => $status]);
    }

    public function updateOperationMode($branchId, $mode)
    {
        $data = [
            'operation_mode' => $mode,
            'is_online' => ($mode === 'online') ? true : false
        ];
        return $this->update($branchId, $data);
    }

    public function getOnlineBranches($companyId = null)
    {
        $builder = $this->where('is_online', true);
        if ($companyId) {
            $builder->where('company_id', $companyId);
        }
        return $builder->findAll();
    }

    public function getOfflineBranches($companyId = null)
    {
        $builder = $this->where('is_online', false);
        if ($companyId) {
            $builder->where('company_id', $companyId);
        }
        return $builder->findAll();
    }
}