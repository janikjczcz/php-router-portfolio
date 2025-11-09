<?php

$siteName = "Simple Portfolio";
$author = "Jaroslav Janik";

function pageTitle($pageTitle)
{
    global $siteName;
    return "$pageTitle | $siteName";
}

function author()
{
    global $author;
    return "$author";
}

;
function dd($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
}

function isUrl($value)
{
    return parse_url($_SERVER['REQUEST_URI'])["path"] === $value;
}

;