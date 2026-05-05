<?php

namespace app\Services;

use app\Core\Env;

class ApiService
{
    /**
     * Search for DNI or RUC using ApisPeru
     * 
     * @param string $type 'DNI' or 'RUC'
     * @param string $number Document number
     * @return array [success: bool, data: array|null, message: string|null]
     */
    public static function searchDocument($type, $number)
    {
        $token = Env::get('APISPERU_TOKEN');
        if (!$token) {
            return ['success' => false, 'message' => 'Token de API no configurado'];
        }

        $endpoint = strtolower($type) === 'dni' ? 'dni' : 'ruc';
        $url = "https://dniruc.apisperu.com/api/v1/{$endpoint}/{$number}?token={$token}";

        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 5,
                    'ignore_errors' => true
                ]
            ]);

            $response = @file_get_contents($url, false, $context);
            if ($response === false) {
                return ['success' => false, 'message' => 'Error al conectar con el servicio de consulta'];
            }

            $result = json_decode($response, true);
            if (($type === 'DNI' && isset($result['dni'])) || ($type === 'RUC' && isset($result['ruc']))) {
                return [
                    'success' => true,
                    'data' => $result
                ];
            } else {
                return ['success' => false, 'message' => $result['message'] ?? 'Documento no encontrado'];
            }
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error de conexión: ' . $e->getMessage()];
        }
    }
}
