<?php
class XML {
    public static function toXml($data, $rootNodeName = 'response') {
        // Fix: Remove any output buffer content
        if (ob_get_length()) {
            ob_clean();
        }

        $xml = new SimpleXMLElement("<?xml version=\"1.0\"?><{$rootNodeName}></{$rootNodeName}>");

        $convert = function($data, &$xml) use (&$convert) {
            foreach ($data as $key => $value) {
                $key = is_numeric($key) ? "item{$key}" : $key;
                if (is_array($value)) {
                    $sub = $xml->addChild($key);
                    $convert($value, $sub);
                } else {
                    $xml->addChild($key, htmlspecialchars($value));
                }
            }
        };

        $convert($data, $xml);

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;

        return $dom->saveXML();
    }
}
