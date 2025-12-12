<?php

class XMLRequest {
    public static function parse() {
        $raw = file_get_contents("php://input");

        if (!trim($raw)) {
            return [];
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($raw, "SimpleXMLElement", LIBXML_NOCDATA);

        if ($xml === false) {
            return null;
        }

        return json_decode(json_encode($xml), true);
    }
}
