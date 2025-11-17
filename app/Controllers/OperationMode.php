<?php
namespace App\Controllers;

use App\Models\BranchModel;
use App\Models\SyncLogModel;

class OperationMode extends BaseApiController
{
    protected $branchModel;
    protected $syncLogModel;

    public function __construct()
    {
        $this->branchModel = new BranchModel();
        $this->syncLogModel = new SyncLogModel();
    }

    public function switchToOnline($branchId)
    {
        return $this->updateOperationMode($branchId, 'online');
    }

    public function switchToOffline($branchId)
    {
        return $this->updateOperationMode($branchId, 'offline');
    }

    public function switchToPartial($branchId)
    {
        return $this->updateOperationMode($branchId, 'partial');
    }

    public function switchToPartialOffline($branchId)
    {
        return $this->updateOperationMode($branchId, 'partial_offline');
    }

    private function updateOperationMode($branchId, $mode)
    {
        $branch = $this->branchModel->find($branchId);
        
        if (!$branch) {
            return $this->errorResponse('Branch not found', 404);
        }

        $data = [
            'operation_mode' => $mode,
            'is_online' => ($mode === 'online') ? true : false
        ];

        if ($this->branchModel->update($branchId, $data)) {
            // Log mode change
            $this->syncLogModel->logSyncAction(
                $branchId, 
                'branches', 
                $branchId, 
                'update', 
                ['operation_mode' => $mode]
            );

            return $this->successResponse(null, "Operation mode changed to {$mode}");
        }

        return $this->errorResponse('Failed to update operation mode', 500);
    }

    public function getStatus($branchId)
    {
        $branch = $this->branchModel->find($branchId);
        
        if (!$branch) {
            return $this->errorResponse('Branch not found', 404);
        }

        $status = [
            'branch_id' => $branch['id'],
            'branch_name' => $branch['name'],
            'current_mode' => $branch['operation_mode'],
            'is_online' => $branch['is_online'],
            'sync_status' => $branch['sync_status'],
            'last_sync' => $branch['updated_at']
        ];

        return $this->successResponse($status, 'Operation mode status retrieved');
    }
}