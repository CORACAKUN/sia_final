<?php

class Response {
    public static function send($data, $status = 200, $format = 'json') {
        http_response_code($status);

        // Clean output buffer first
        if (ob_get_length()) {
            ob_clean();
        }

        if ($format === 'xml') {
            header("Content-Type: application/xml; charset=UTF-8");
            echo XML::toXml($data, 'response');
        } else {
            header("Content-Type: application/json; charset=UTF-8");
            echo json_encode($data, JSON_PRETTY_PRINT);
        }
        exit;
    }
}
