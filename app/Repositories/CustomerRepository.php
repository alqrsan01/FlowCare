<?php
namespace App\Repositories;

use App\Config\Database;
use PDO;

class CustomerRepository
{
    public static function all()
    {
        $db = Database::connect();

        $stmt = $db->query(
            "SELECT id,name,email,phone
             FROM customers"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "SELECT *
             FROM customers
             WHERE id=:id"
        );

        $stmt->execute([
            "id" => $id,
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($name, $email, $password, $phone, $image)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "INSERT INTO customers
        (name,email,password,phone,id_image_path)
        VALUES (:name,:email,:password,:phone,:image)"
        );

        $stmt->execute([
            "name"     => $name,
            "email"    => $email,
            "password" => $password,
            "phone"    => $phone,
            "image"    => $image,
        ]);

        return $db->lastInsertId();
    }
}
