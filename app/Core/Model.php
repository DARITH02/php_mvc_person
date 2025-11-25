<?php

namespace App\Core;

use App\Core\Database;
use Exception;
use PDO;

class Model
{
    protected $table;
    protected $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function all()
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id=:id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        if (empty($data) || !is_array($data)) {
            throw new \Exception("Invalid data for insert.");
        }

        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->pdo->prepare($sql);

        if (!$stmt->execute($data)) {
            throw new \Exception("Failed to insert data.");
        }

        return $this->pdo->lastInsertId();
    }

    public function update($id, $data)
    {
        $set = "";
        foreach ($data as $key => $value) {
            $set .= "$key=:$key, ";
        }
        $set = rtrim($set, ", ");
        $data['id'] = $id;
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET $set WHERE id=:id");
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute(['id' => $id]);
    }



    public function emailExists($email)
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM {$this->table} WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetchColumn() ? true : false;
    }
    public function phoneExists($phone)
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM {$this->table} WHERE phone = :phone");
        $stmt->execute(['phone' => $phone]);
        return $stmt->fetchColumn() ? true : false;
    }

    // public static function __callStatic($method, $args)
    // {
    //     $instance = new static(); // instantiate the called model
    //     if (method_exists($instance, $method)) {
    //         return $instance->$method(...$args);
    //     }
    //     throw new \Exception("Method $method does not exist in " . get_class($instance));
    // }
}