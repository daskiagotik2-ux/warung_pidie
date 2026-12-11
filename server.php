<?php

$publicPath = realpath(__DIR__.'/public');
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
$requestedFile = realpath($publicPath.$uri);
$publicPathPrefix = rtrim($publicPath, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
$isStorageRequest = str_starts_with($uri, '/storage/');
$publicMediaRoot = realpath(__DIR__.'/storage/app/public');
$publicMediaPrefix = $publicMediaRoot === false
    ? null
    : rtrim($publicMediaRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
$isPublicMedia = preg_match('#\A/storage/(?:products|profile-photos|stores/(?:logos|banners))/[\w.-]+(?:/[\w.-]+)*\z#', $uri) === 1
    && ! in_array('..', explode('/', $uri), true);

if (
    (
        $isPublicMedia
        && $publicMediaPrefix !== null
        && $requestedFile !== false
        && str_starts_with($requestedFile, $publicMediaPrefix)
        && is_file($requestedFile)
    )
    || (
        ! $isStorageRequest
        && $uri !== '/'
        && $requestedFile !== false
        && str_starts_with($requestedFile, $publicPathPrefix)
        && is_file($requestedFile)
    )
) {
    return false;
}

require_once $publicPath.'/index.php';
