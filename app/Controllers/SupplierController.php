<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Models\Supplier;

class SupplierController extends Controller
{
    private $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new Supplier();
    }

    public function index()
    {
        $this->render('inventory/suppliers', [
            'title' => 'Gestión de Proveedores',
            'scripts' => ['inventory-suppliers']
        ]);
    }

    public function create()
    {
        $this->render('inventory/supplier_form', [
            'isEdit' => false,
            'isView' => false,
            'title' => 'Nuevo Proveedor',
            'scripts' => ['inventory-supplier-form']
        ]);
    }

    public function edit($id)
    {
        $supplier = $this->supplierModel->getById($id);
        if (!$supplier) {
            header('Location: /Facturacion_Electronica/inventario/proveedores');
            exit;
        }

        $this->render('inventory/supplier_form', [
            'isEdit' => true,
            'isView' => false,
            'supplier' => $supplier,
            'title' => 'Editar Proveedor',
            'scripts' => ['inventory-supplier-form']
        ]);
    }

    public function show($id)
    {
        $supplier = $this->supplierModel->getById($id);
        if (!$supplier) {
            header('Location: /Facturacion_Electronica/inventario/proveedores');
            exit;
        }

        $this->render('inventory/supplier_form', [
            'isEdit' => false,
            'isView' => true,
            'supplier' => $supplier,
            'title' => 'Detalle del Proveedor',
            'scripts' => ['inventory-supplier-form']
        ]);
    }

    public function data()
    {
        $input = $this->getJsonInput();
        $page = $input['page'] ?? 1;
        $perPage = $input['per_page'] ?? 10;
        $search = $input['search'] ?? '';
        $status = $input['status'] ?? '';

        $result = $this->supplierModel->getAll($page, $perPage, $search, $status);
        $this->jsonResponse(true, 'Proveedores cargados', $result);
    }

    public function store()
    {
        $data = $this->getJsonInput();
        
        if (empty($data['ruc']) || empty($data['name'])) {
            $this->jsonResponse(false, 'El RUC y la Razón Social son obligatorios');
            return;
        }

        if ($this->supplierModel->create($data)) {
            $this->jsonResponse(true, 'Proveedor creado correctamente');
        } else {
            $this->jsonResponse(false, 'Error al crear el proveedor');
        }
    }

    public function update()
    {
        $data = $this->getJsonInput();
        $id = $data['id'] ?? null;
        
        if (!$id || empty($data['ruc']) || empty($data['name'])) {
            $this->jsonResponse(false, 'Datos incompletos para actualizar');
            return;
        }

        if ($this->supplierModel->update($id, $data)) {
            $this->jsonResponse(true, 'Proveedor actualizado correctamente');
        } else {
            $this->jsonResponse(false, 'Error al actualizar el proveedor');
        }
    }

    public function delete()
    {
        $data = $this->getJsonInput();
        $id = $data['id'] ?? null;

        if (!$id) {
            $this->jsonResponse(false, 'ID no proporcionado');
            return;
        }

        if ($this->supplierModel->delete($id)) {
            $this->jsonResponse(true, 'Proveedor eliminado');
        } else {
            $this->jsonResponse(false, 'Error al eliminar el proveedor');
        }
    }

    public function toggleStatus()
    {
        $data = $this->getJsonInput();
        $id = $data['id'] ?? null;
        $status = $data['status'] ?? null;

        if (!$id || !$status) {
            $this->jsonResponse(false, 'Datos incompletos');
            return;
        }

        if ($this->supplierModel->updateStatus($id, $status)) {
            $this->jsonResponse(true, 'Estado actualizado');
        } else {
            $this->jsonResponse(false, 'Error al actualizar estado');
        }
    }
}
