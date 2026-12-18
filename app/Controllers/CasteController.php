<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CasteModel;

class CasteController extends BaseController
{
    protected $casteModel;

    public function __construct()
    {
        $this->casteModel = new CasteModel();
    }

    // Display all castes
    public function index()
    {
        $data['castes'] = $this->casteModel
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('caste/index', $data);
    }

    // Insert caste
    public function insert()
    {
        $name = strtoupper(trim($this->request->getPost('name')));

        if (empty($name)) {
            return redirect()->back()->with('error', 'Caste name is required.');
        }

        // Check duplicate caste
        $existing = $this->casteModel
            ->where('name', $name)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Caste already exists.');
        }

        $this->casteModel->insert([
            'name'   => strtoupper(trim($name)),
            'status' => 1
        ]);

        return redirect()->back()->with('success', 'Caste added successfully.');
    }

    // Delete caste
    public function delete($id)
    {
        $caste = $this->casteModel->find($id);

        if (!$caste) {
            return redirect()->back()->with('error', 'Caste not found.');
        }

        $this->casteModel->delete($id);

        return redirect()->back()->with('success', 'Caste deleted successfully.');
    }
}
