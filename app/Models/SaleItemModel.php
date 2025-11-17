<?php
namespace App\Models;

use CodeIgniter\Model;

class SaleItemModel extends Model
{
    protected $table            = 'sale_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['sale_id', 'product_id', 'quantity', 'unit_price', 'total_price'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';

    public function getItemsBySale($saleId)
    {
        return $this->where('sale_id', $saleId)->findAll();
    }

    public function getSalesByProduct($productId)
    {
        return $this->where('product_id', $productId)->findAll();
    }

    public function getDailySalesByProduct($productId, $date)
    {
        return $this->select('sale_items.*, sales.created_at as sale_date')
                   ->join('sales', 'sales.id = sale_items.sale_id')
                   ->where('sale_items.product_id', $productId)
                   ->where('DATE(sales.created_at)', $date)
                   ->findAll();
    }
}