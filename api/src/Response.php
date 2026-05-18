<?php
/**
 * Response.php — Standardised JSON response helper
 */
class Response {

    /**
     * Send a success response.
     *
     * @param mixed  $data    Payload (array, object, null)
     * @param int    $code    HTTP status code
     * @param string $message Optional human-readable message
     */
    public static function success(mixed $data = null, int $code = 200, string $message = 'OK'): void {
        self::send([
            'status'  => 'success',
            'code'    => $code,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    /**
     * Send an error response.
     */
    public static function error(string $message, int $code = 400, mixed $details = null): void {
        $body = [
            'status'  => 'error',
            'code'    => $code,
            'message' => $message,
        ];
        if ($details !== null) {
            $body['details'] = $details;
        }
        self::send($body, $code);
    }

    private static function send(array $body, int $code): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
