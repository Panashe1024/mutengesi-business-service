<?php
namespace App\Controllers;

use App\Models\SyncLogModel;
use App\Models\SaleModel;
use App\Models\BranchModel;
use App\Models\ProductModel;

class Sync extends BaseApiController
{
    protected $syncLogModel;
    protected $saleModel;
    protected $branchModel;
    protected $productModel;

    public function __construct()
    {
        $this->syncLogModel = new SyncLogModel();
        $this->saleModel = new SaleModel();
        $this->branchModel = new BranchModel();
        $this->productModel = new ProductModel();
    }

    public function syncBranchData($branchId)
    {
        $branch = $this->branchModel->find($branchId);
        
        if (!$branch) {
            return $this->errorResponse('Branch not found', 404);
        }

        $pendingSync = $this->syncLogModel->getPendingSync($branchId);
        $results = [];

        foreach ($pendingSync as $syncItem) {
            try {
                $this->processSyncItem($syncItem);
                $this->syncLogModel->markAsSynced($syncItem['id']);
                $results[] = [
                    'id' => $syncItem['id'],
                    'status' => 'synced',
                    'message' => 'Successfully synced'
                ];
            } catch (\Exception $e) {
                $this->syncLogModel->markAsFailed($syncItem['id']);
                $results[] = [
                    'id' => $syncItem['id'],
                    'status' => 'failed',
                    'message' => $e->getMessage()
                ];
            }
        }

        return $this->successResponse([
            'total' => count($pendingSync),
            'results' => $results
        ], 'Sync completed');
    }

    private function processSyncItem($syncItem)
    {
        // Implement your sync logic here
        // This would typically send data to a central server or cloud
        // For now, we'll just simulate the sync
        
        $data = json_decode($syncItem['data'] ?? '{}', true);
        
        switch ($syncItem['table_name']) {
            case 'sales':
                // Sync sale data
                $this->syncSaleData($syncItem['record_id'], $data);
                break;
            case 'products':
                // Sync product data
                $this->syncProductData($syncItem['record_id'], $data);
                break;
            case 'branches':
                // Sync branch data
                $this->syncBranchDataToCentral($syncItem['record_id'], $data);
                break;
        }

        // Simulate network delay
        sleep(1);
    }

    private function syncSaleData($saleId, $data)
    {
        // Update sale sync status
        $this->saleModel->updateSyncStatus($saleId, 'synced');
    }

    private function syncProductData($productId, $data)
    {
        // Sync product to central server
    }

    private function syncBranchDataToCentral($branchId, $data)
    {
        // Sync branch changes to central server
    }

    public function getSyncStatus($branchId)
    {
        $stats = $this->syncLogModel->getSyncStats($branchId);
        $branch = $this->branchModel->find($branchId);

        $status = [
            'branch_id' => $branchId,
            'branch_name' => $branch['name'] ?? 'Unknown',
            'operation_mode' => $branch['operation_mode'] ?? 'online',
            'sync_stats' => $stats,
            'last_sync' => date('Y-m-d H:i:s')
        ];

        return $this->successResponse($status, 'Sync status retrieved');
    }

    public function getPendingSync($branchId)
    {
        $pending = $this->syncLogModel->getPendingSync($branchId);
        return $this->successResponse($pending, 'Pending sync items retrieved');
    }

    public function forceOnlineSync($branchId)
    {
        $this->branchModel->updateOperationMode($branchId, 'online');
        $this->syncBranchData($branchId);
        
        return $this->successResponse(null, 'Forced online sync completed');
    }

    public function prepareOfflineMode($branchId)
    {
        // Sync all pending data before going offline
        $this->syncBranchData($branchId);
        $this->branchModel->updateOperationMode($branchId, 'offline');
        
        return $this->successResponse(null, 'Prepared for offline mode');
    }

    public function partialSync($branchId)
    {
        // Sync only critical data
        $pendingSales = $this->saleModel->getPendingSyncSales($branchId);
        
        foreach ($pendingSales as $sale) {
            $this->syncSaleData($sale['id'], []);
            $this->saleModel->updateSyncStatus($sale['id'], 'synced');
        }

        return $this->successResponse([
            'synced_sales' => count($pendingSales)
        ], 'Partial sync completed');
    }
}