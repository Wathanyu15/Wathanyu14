<?php

$doc = rtrim(str_repeat('\\','/' ,realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$root = rtrim(str_repeat('\\','/' ,realpath(dirname(__DIR__))), '/');
$BASE = str_replace($doc, '' , $root);