<?php
function getProxy(string $url): string
{
    
    $sslOptions = [
        'ssl' => [
            'verify_peer'      => false,
            'verify_peer_name' => false,
        ],
    ];

    
    $context  = stream_context_create($sslOptions);
    $response = @file_get_contents($url, false, $context);

    if ($response !== false) {
        return $response;
    }

    
    $proxyOptions = array_merge($sslOptions, [
        'http' => [
            'proxy'            => 'tcp://172.16.0.54:8080',
            'request_fulluri'  => true,
        ],
    ]);
    $context  = stream_context_create($proxyOptions);
    $response = @file_get_contents($url, false, $context);

    if ($response !== false) {
        return $response;
    }

    
    return json_encode(['results' => [], 'cast' => []]);
}
?>
