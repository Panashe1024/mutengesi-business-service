<?php
namespace App\Models;

use CodeIgniter\Model;

class SyncLogModel extends Model
{
    protected $table            = 'sync_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['branch_id', 'table_name', 'record_id', 'action', 'sync_status', 'data'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';

    public function logSyncAction($branchId, $tableName, $recordId, $action, $data = null)
    {
        $logData = [
            'branch_id' => $branchId,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'action' => $action,
            'sync_status' => 'pending',
            'data' => $data ? json_encode($data) : null
        ];

        return $this->insert($logData);
    }

    public function getPendingSync($branchId)
    {
        return $this->where(['branch_id' => $branchId, 'sync_status' => 'pending'])
                   ->orderBy('created_at', 'ASC')
                   ->findAll();
    }

    public function markAsSynced($logId)
    {
        return $this->update($logId, ['sync_status' => 'synced']);
    }

    public function markAsFailed($logId)
    {
        return $this->update($logId, ['sync_status' => 'failed']);
    }

    public function getSyncStats($branchId)
    {
        $pending = $this->where(['branch_id' => $branchId, 'sync_status' => 'pending'])->countAllResults();
        $synced = $this->where(['branch_id' => $branchId, 'sync_status' => 'synced'])->countAllResults();
        $failed = $this->where(['branch_id' => $branchId, 'sync_status' => 'failed'])->countAllResults();

        return [
            'pending' => $pending,
            'synced' => $synced,
            'failed' => $failed,
            'total' => $pending + $synced + $failed
        ];
    }
}