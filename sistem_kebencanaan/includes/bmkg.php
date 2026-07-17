<?php
function bmkgGetJson($url)
{
    $context = stream_context_create([
        'http' => [
            'timeout' => 8,
            'header' => "User-Agent: SistemKebencanaan/1.0\r\n"
        ]
    ]);

    $response = @file_get_contents($url, false, $context);

    if($response === false && function_exists('curl_init')){
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 8);
        curl_setopt($curl, CURLOPT_USERAGENT, 'SistemKebencanaan/1.0');
        $response = curl_exec($curl);
        curl_close($curl);
    }

    if($response === false || $response == ''){
        return null;
    }

    return json_decode($response, true);
}

function bmkgCoordinates($coordinates)
{
    $parts = explode(',', $coordinates);

    if(count($parts) != 2){
        return [null, null];
    }

    return [(float) trim($parts[0]), (float) trim($parts[1])];
}

function bmkgLatestEarthquake()
{
    $data = bmkgGetJson('https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json');

    if(!$data || !isset($data['Infogempa']['gempa'])){
        return null;
    }

    return $data['Infogempa']['gempa'];
}

function bmkgRecentEarthquakes()
{
    $data = bmkgGetJson('https://data.bmkg.go.id/DataMKG/TEWS/gempaterkini.json');

    if(!$data || !isset($data['Infogempa']['gempa'])){
        return [];
    }

    return $data['Infogempa']['gempa'];
}
?>
