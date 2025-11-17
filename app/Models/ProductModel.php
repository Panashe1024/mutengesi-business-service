<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['company_id', 'name', 'description', 'price', 'stock_quantity', 'barcode'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'company_id' => 'required|numeric',
        'name' => 'required|min_length[3]|max_length[255]',
        'price' => 'required|decimal',
        'stock_quantity' => 'required|numeric'
    ];

    public function getByCompany($companyId)
    {
        return $this->where('company_id', $companyId)->findAll();
    }

    public function getByBranch($branchId)
    {
        // First get the branch to find company_id
        $branchModel = new BranchModel();
        $branch = $branchModel->find($branchId);
        
        if (!$branch) {
            return [];
        }

        return $this->where('company_id', $branch['company_id'])->findAll();
    }

    public function updateStock($productId, $quantity)
    {
        return $this->update($productId, ['stock_quantity' => $quantity]);
    }

    public function decreaseStock($productId, $quantity)
    {
        $product = $this->find($productId);
        if ($product) {
            $newStock = $product['stock_quantity'] - $quantity;
            return $this->update($productId, ['stock_quantity' => $newStock]);
        }
        return false;
    }
}