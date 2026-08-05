<?php

namespace utils;

use InvalidArgumentException;

class ImageUtils
{
    public static function resizeImage($sourcePath, $destinationPath, $newWidth, $newHeight)
    {
        // Get the image dimensions and type
        list($width, $height, $type) = getimagesize($sourcePath);

        // Create a new image from file
        switch ($type) {
            case IMAGETYPE_GIF:
                $src = imagecreatefromgif($sourcePath);
                break;
            case IMAGETYPE_JPEG:
                $src = imagecreatefromjpeg($sourcePath);
                break;
            case IMAGETYPE_PNG:
                $src = imagecreatefrompng($sourcePath);
                break;
            default:
                throw new InvalidArgumentException('Invalid image type');
        }

        // Create a new true color image
        $dst = imagecreatetruecolor($newWidth, $newHeight);

        // Copy and resize the original image to the new image
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Output the image to a file
        switch ($type) {
            case IMAGETYPE_GIF:
                imagegif($dst, $destinationPath);
                break;
            case IMAGETYPE_JPEG:
                imagejpeg($dst, $destinationPath);
                break;
            case IMAGETYPE_PNG:
                imagepng($dst, $destinationPath);
                break;
        }

        // Free up memory
        imagedestroy($src);
        imagedestroy($dst);
    }
}