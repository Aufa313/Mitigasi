<?php
function loadJsonData($path, $defaultData = [])
{
    if(!file_exists($path)){
        file_put_contents($path, json_encode($defaultData, JSON_PRETTY_PRINT));
        return $defaultData;
    }

    $content = file_get_contents($path);
    $data = json_decode($content, true);

    if(!is_array($data)){
        return $defaultData;
    }

    return $data;
}

function saveJsonData($path, $data)
{
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

function nextJsonId($items)
{
    $maxId = 0;

    foreach($items as $item){
        if(isset($item['id']) && $item['id'] > $maxId){
            $maxId = $item['id'];
        }
    }

    return $maxId + 1;
}
?>
