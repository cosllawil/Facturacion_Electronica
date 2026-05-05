<?php

namespace app\Core;

class FileService
{
    public static function upload($file, $directory, $prefix = '')
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $basePath = dirname(__DIR__, 2);
        // Ensure directory has leading and trailing slashes
        $directory = '/' . trim($directory, '/') . '/';
        $absoluteDir = $basePath . $directory;

        if (!is_dir($absoluteDir)) {
            mkdir($absoluteDir, 0777, true);
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = ($prefix ? $prefix . '_' : '') . time() . '_' . uniqid() . '.' . $extension;
        $targetPath = $absoluteDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Return path relative to project root with base folder
            return '/Facturacion_Electronica' . $directory . $filename;
        }

        return null;
    }
}
