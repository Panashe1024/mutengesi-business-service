<?php
namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table            = 'sales';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['branch_id', 'transaction_code', 'total_amount', 'payment_method', 'operation_mode', 'sync_status'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function processSale($saleData, $items)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Insert sale
            $saleId = $this->insert($saleData);
            
            if (!$saleId) {
                throw new \Exception('Failed to insert sale');
            }
            
            // Insert sale items
            $saleItemModel = new SaleItemModel();
            foreach ($items as $item) {
                $item['sale_id'] = $saleId;
                $item['total_price'] = $item['quantity'] * $item['unit_price'];
                
                // Update product stock
                $productModel = new ProductModel();
                $productModel->decreaseStock($item['product_id'], $item['quantity']);
                
                $saleItemModel->insert($item);
            }

            $db->transComplete();
            return $saleId;
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Sale processing failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getPendingSyncSales($branchId)
    {
        return $this->where(['branch_id' => $branchId, 'sync_status' => 'pending'])->findAll();
    }

    public function getSalesByBranch($branchId, $limit = 50)
    {
        return $this->where('branch_id', $branchId)
                   ->orderBy('created_at', 'DESC')
                   ->findAll($limit);
    }

    public function getSalesByDate($date)
    {
        return $this->where('DATE(created_at)', $date)->findAll();
    }

    public function updateSyncStatus($saleId, $status)
    {
        return $this->update($saleId, ['sync_status' => $status]);
    }

    public function getTotalSalesByBranch($branchId, $startDate = null, $endDate = null)
    {
        $builder = $this->where('branch_id', $branchId);
        
        if ($startDate) {
            $builder->where('DATE(created_at) >=', $startDate);
        }
        if ($endDate) {
            $builder->where('DATE(created_at) <=', $endDate);
        }

        return $builder->selectSum('total_amount')->get()->getRow()->total_amount ?? 0;
    }
}