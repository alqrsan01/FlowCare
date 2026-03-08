<?php
namespace App\Services;

class FileService
{
    public static function uploadCustomerId($file)
    {
        $allowed = ["image/jpeg", "image/png", "image/jpg"];

        if (! in_array($file["type"], $allowed)) {
            throw new \Exception("Invalid file type");
        }

        if ($file["size"] > 5 * 1024 * 1024) {
            throw new \Exception("File too large");
        }

        $name = uniqid() . "_" . $file["name"];

        $path = __DIR__ . "/../../storage/customer_ids/" . $name;

        move_uploaded_file($file["tmp_name"], $path);

        return "storage/customer_ids/" . $name;
    }

    public static function uploadAttachment($file)
    {
        $allowed = [
            "image/jpeg",
            "image/png",
            "application/pdf",
        ];

        if (! in_array($file["type"], $allowed)) {
            throw new \Exception("Invalid file type");
        }

        if ($file["size"] > 5 * 1024 * 1024) {
            throw new \Exception("File too large");
        }

        $name = uniqid() . "_" . $file["name"];

        $path = __DIR__ . "/../../storage/attachments/" . $name;

        move_uploaded_file($file["tmp_name"], $path);

        return "storage/attachments/" . $name;
    }
}
