<?php 

class DBInit {

    private static $instance = null;

    private function __construct() {}

    private function __clone() {}

    public static function getInstance() {
        if (!self::$instance) {
            $host = getenv("THREADIT_DB_HOST");
            $user = getenv("THREADIT_DB_USER");
            $password = getenv("THREADIT_DB_PASSWORD");
            $schema = getenv("THREADIT_DB_NAME");

            if ($host === false || $host === ""
                || $user === false || $user === ""
                || $password === false || $password === ""
                || $schema === false || $schema === "") {
                throw new RuntimeException("ThreadIt database configuration is incomplete.");
            }

            $config = "mysql:host=" . $host
                    . ";dbname=" . $schema
                    . ";charset=utf8mb4";
            $options = array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_PERSISTENT => true
            );

            self::$instance = new PDO($config, $user, $password, $options);
        }

        return self::$instance;
    }

}