<?php
namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\CompanyModel;

class Companies extends ResourceController
{
    use ResponseTrait;

    protected $model;

    public function __construct()
    {
        $this->model = new CompanyModel();
    }

    public function index()
    {
        try {
            $companies = $this->model->findAll();
            return $this->respond([
                'status' => 200,
                'message' => 'Companies retrieved successfully',
                'data' => $companies
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 500,
                'message' => 'Failed to retrieve companies: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id = null)
    {
        try {
            $company = $this->model->find($id);
            if ($company) {
                return $this->respond([
                    'status' => 200,
                    'message' => 'Company found',
                    'data' => $company
                ]);
            }
            return $this->respond([
                'status' => 404,
                'message' => 'Company not found'
            ], 404);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 500,
                'message' => 'Error retrieving company: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        try {
            // Get raw input and decode JSON manually
            $rawInput = $this->request->getBody();
            $data = json_decode($rawInput, true);
            
            // Validate JSON
            if (json_last_error() !== JSON_ERROR_NONE) {
                return $this->respond([
                    'status' => 400,
                    'message' => 'Invalid JSON input'
                ], 400);
            }

            // Validate required fields
            if (!isset($data['name']) || empty(trim($data['name']))) {
                return $this->respond([
                    'status' => 400,
                    'message' => 'Company name is required'
                ], 400);
            }

            // Insert company
            if ($this->model->insert($data)) {
                $companyId = $this->model->getInsertID();
                return $this->respond([
                    'status' => 201,
                    'message' => 'Company created successfully',
                    'data' => ['id' => $companyId]
                ], 201);
            } else {
                // Get validation errors
                $errors = $this->model->errors();
                return $this->respond([
                    'status' => 400,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ], 400);
            }
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 500,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update($id = null)
    {
        try {
            // Check if company exists
            $company = $this->model->find($id);
            if (!$company) {
                return $this->respond([
                    'status' => 404,
                    'message' => 'Company not found'
                ], 404);
            }

            // Get raw input and decode JSON manually
            $rawInput = $this->request->getBody();
            $data = json_decode($rawInput, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                return $this->respond([
                    'status' => 400,
                    'message' => 'Invalid JSON input'
                ], 400);
            }

            // Update company
            if ($this->model->update($id, $data)) {
                return $this->respond([
                    'status' => 200,
                    'message' => 'Company updated successfully'
                ]);
            } else {
                $errors = $this->model->errors();
                return $this->respond([
                    'status' => 400,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ], 400);
            }
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 500,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function delete($id = null)
    {
        try {
            // Check if company exists
            $company = $this->model->find($id);
            if (!$company) {
                return $this->respond([
                    'status' => 404,
                    'message' => 'Company not found'
                ], 404);
            }

            // Delete company
            if ($this->model->delete($id)) {
                return $this->respond([
                    'status' => 200,
                    'message' => 'Company deleted successfully'
                ]);
            } else {
                return $this->respond([
                    'status' => 500,
                    'message' => 'Failed to delete company'
                ], 500);
            }
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 500,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Simple test method
    public function test()
    {
        return $this->respond([
            'status' => 200,
            'message' => 'Companies controller is working!'
        ]);
    }
}