<?php

namespace app\Controllers;

use app\Core\Controller;
use app\Core\FileService;

class CatalogController extends Controller
{
    public function categories()
    {
        $categoryModel = new \app\Models\Category();
        $categories = $categoryModel->getHierarchical();

        $this->render('catalog/categories', [
            'title' => "Categorías",
            'categories' => $categories,
            'scripts' => ['categories']
        ]);
    }

    public function categoryStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/categorias');
        }

        $data = $this->getJsonInput();
        if (!$data) $data = $_POST;

        if (empty($data['name'])) {
            $this->jsonResponse(['success' => false, 'message' => 'El nombre es obligatorio.']);
        }

        try {
            $categoryModel = new \app\Models\Category();
            if (!empty($data['id'])) {
                $categoryModel->update($data['id'], $data);
                $this->jsonResponse(['success' => true, 'message' => 'Categoría actualizada con éxito.']);
            } else {
                $id = $categoryModel->create($data);
                $this->jsonResponse(['success' => true, 'message' => 'Categoría creada con éxito.', 'id' => $id]);
            }
        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function categoryDelete()
    {
        $data = $this->getJsonInput();

        if (empty($data['id'])) {
            $this->jsonResponse(['success' => false, 'message' => 'ID no proporcionado.']);
        }

        try {
            $categoryModel = new \app\Models\Category();
            $categoryModel->delete($data['id']);
            $this->jsonResponse(['success' => true, 'message' => 'Categoría desactivada con éxito.']);
        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function brands()
    {
        $brandModel = new \app\Models\Brand();
        $brands = $brandModel->all();

        $this->render('catalog/brands', [
            'title' => "Marcas",
            'brands' => $brands,
            'scripts' => ['brands']
        ]);
    }

    public function brandStore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/marcas');
        }

        $data = $_POST;

        // Handle Logo Upload via Service
        $logoPath = FileService::upload($_FILES['logo'] ?? null, '/public/uploads/brands/');
        if ($logoPath) {
            $data['logo'] = '/Facturacion_Electronica' . $logoPath;
        }

        try {
            $brandModel = new \app\Models\Brand();

            // Handle editing logic
            if (!empty($data['id'])) {
                $currentBrand = $brandModel->find($data['id']);
                // Keep existing logo if no new one was uploaded
                if ($currentBrand && !isset($data['logo'])) {
                    $data['logo'] = $currentBrand['logo'];
                }
                $brandModel->update($data['id'], $data);
                $this->jsonResponse(['success' => true, 'message' => 'Marca actualizada con éxito.']);
            } else {
                $id = $brandModel->create($data);
                $this->jsonResponse(['success' => true, 'message' => 'Marca creada con éxito.', 'id' => $id]);
            }
        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function brandDelete()
    {
        $data = $this->getJsonInput();

        if (empty($data['id'])) {
            $this->jsonResponse(['success' => false, 'message' => 'ID de marca no proporcionado.']);
        }

        try {
            $brandModel = new \app\Models\Brand();
            if ($brandModel->delete($data['id'])) {
                $this->jsonResponse(['success' => true, 'message' => 'Marca eliminada con éxito.']);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'No se pudo eliminar la marca.']);
            }
        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
