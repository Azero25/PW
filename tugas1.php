<?php
    $url = "https://jsonplaceholder.typicode.com/posts";

    $response = file_get_contents($url);
    $contents = json_decode($response);
    foreach($contents as $content)
    {
        echo $content->id;
        echo "<br>";
        echo $content->title;
        echo "<br>";
        echo $content->body;
        echo "<br>";
    }
?>