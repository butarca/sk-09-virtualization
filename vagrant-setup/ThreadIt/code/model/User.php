<?php

require_once("model/DBInit.php");
require_once("model/RedisCache.php");

class User {

    public static function getUserByCredential($credential) {

        $db = DBInit::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :credential OR email = :credential LIMIT 1");
        $stmt->execute(array(":credential" => $credential));
        return $stmt->fetch();
    }

    public static function getUserByUsername($username) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(array(":username" => $username));
        return $stmt->fetch();
    }

    public static function getUserByEmail($email) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(array(":email" => $email));
        return $stmt->fetch();
    }

    public static function getUserById($id) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(array(":id" => $id));
        return $stmt->fetch();
    }

    public static function createUser($username, $email, $password) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->execute(array(
            ":username" => $username,
            ":email" => $email,
            ":password" => password_hash($password, PASSWORD_DEFAULT)
        ));
        $id = $db->lastInsertId();
        return self::getUserById($id);
    }

    public static function deleteUser($id) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(array(":id" => $id));
        RedisCache::invalidateAllThreadData();
    }

    public static function updateUser($id, $username, $email, $password) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id");
        $stmt->execute(array(
            ":username" => $username,
            ":email" => $email,
            ":password" => password_hash($password, PASSWORD_DEFAULT),
            ":id" => $id
        ));
        RedisCache::invalidateAllThreadData();
    }

    public static function updateUserProfile($id, $username, $email) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
        $updated = $stmt->execute(array(
            ":username" => $username,
            ":email" => $email,
            ":id" => $id
        ));
        if ($updated) {
            RedisCache::invalidateAllThreadData();
        }
        return $updated;
    }

    public static function updateUserPassword($id, $currentPassword, $newPassword, $confirmPassword) {
        if ($newPassword !== $confirmPassword) {
            return false;
        }

        $user = self::getUserById($id);
        if (!$user || !password_verify($currentPassword, $user["password"])) {
            return false;
        }

        $db = DBInit::getInstance();
        $stmt = $db->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute(array(
            ":password" => password_hash($newPassword, PASSWORD_DEFAULT),
            ":id" => $id
        ));
    }

    public static function verifyUser($credential, $password) {
        $user = self::getUserByCredential($credential);
        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }
        return false;
    }

    public static function deleteUserById($id) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        $deleted = $stmt->execute(array(":id" => $id));
        if ($deleted) {
            RedisCache::invalidateAllThreadData();
        }
        return $deleted;
    }
}