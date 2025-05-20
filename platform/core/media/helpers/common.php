<?php

if (!function_exists('is_image')) {
    /**
     * Is the mime type an image
     *
     * @param string $mimeType
     * @return bool
     */
    function is_image($mimeType)
    {
        return RvMedia::isImage($mimeType);
    }
}

if (!function_exists('get_image_url')) {
    /**
     * @param string $url
     * @param string $size
     * @param bool $relativePath
     * @param null $default
     * @return string
     */
    function get_image_url($url, $size = null, $relativePath = false, $default = null)
    {
        return RvMedia::getImageUrl($url, $size, $relativePath, $default);
    }
}

if (!function_exists('get_object_image')) {
    /**
     * @param string $image
     * @param null $size
     * @param bool $relativePath
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
    function get_object_image($image, $size = null, $relativePath = false)
    {
        return RvMedia::getObjectImage($image, $size, $relativePath);
    }
}
if (!function_exists('get_object_image_thumb')) {
    /**
     * @param string $image
     * @param null $size
     * @param bool $relativePath
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
    function get_object_image_thumb($image, $size=250)
    {
        $mg = explode(".", $image);
        $mg = $mg[0].'-'.$size.'.'.$mg[1];
        return $mg;
    }
}

if (!function_exists('getTimeAgo')) {
    /**
     * @param string $image
     * @param null $size
     * @param bool $relativePath
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
    function getTimeAgo($carbonObject)
    {
        return str_ireplace(
        [' seconds', ' second', ' minutes', ' minute', ' hours', ' hour', ' days', ' day', ' weeks', ' week'], 
        ['s', 's', 'm', 'm', 'h', 'h', 'd', 'd', 'w', 'w'], 
        $carbonObject->diffForHumans()
    );
    }
}

if (!function_exists('rv_media_handle_upload')) {
    /**
     * @param \Illuminate\Http\UploadedFile $fileUpload
     * @param int $folderId
     * @param string $path
     * @return array|\Illuminate\Http\JsonResponse
     */
    function rv_media_handle_upload($fileUpload, $folderId = 0, $path = '')
    {
        return RvMedia::handleUpload($fileUpload, $folderId, $path);
    }
}

if (!function_exists('get_pdf_from_array')) {
    /**
     * @param string $image
     * @param null $size
     * @param bool $relativePath
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
    function get_pdf_from_array($string)
    {
        $fps = $string;

            if(is_array($fps) &&!empty($fps)){
                foreach ($fps as $fp) {
                    $info = pathinfo($fp);
                    if ($info["extension"] == "pdf"){
                        return $fp;
                    }
                }
            }
        return "";
    }
}

if (!function_exists('omit_pdfs')) {
    /**
     * @param string $image
     * @param null $size
     * @param bool $relativePath
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
    function omit_pdfs($array)
    {
        $fps = $array;

            if(is_array($fps) &&!empty($fps)){
                foreach ($fps as $ind=>$fp) {
                    $info = pathinfo($fp);
                    if ($info["extension"] == "pdf"){
                        unset($fps[$ind]);
                    }
                }
            }
        return $fps;
    }
}

