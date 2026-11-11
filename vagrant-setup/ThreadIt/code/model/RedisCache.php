<?php

class RedisCache {

    private static $client = null;
    private static $connectionFailed = false;

    private static function client() {
        if (self::$client !== null) {
            return self::$client;
        }

        if (self::$connectionFailed) {
            return null;
        }

        if (!class_exists("Redis")) {
            error_log("[ThreadIt Redis cache] The PHP Redis extension is not loaded.");
            self::$connectionFailed = true;
            return null;
        }

        $host = getenv("THREADIT_REDIS_HOST") ?: "127.0.0.1";
        $port = (int)(getenv("THREADIT_REDIS_PORT") ?: 6379);
        $client = new Redis();

        $password = getenv("THREADIT_REDIS_PASSWORD") ?: "";

        try {
            // old: if (!$client->connect($host, $port, 0.5)) {
            if (!$client->connect($host, $port, 0.5)
                || ($password !== "" && !$client->auth($password))) {
                error_log("[ThreadIt Redis cache] Could not connect to Redis at {$host}:{$port}.");
                self::$connectionFailed = true;
                return null;
            }
        } catch (RedisException $e) {
            error_log("[ThreadIt Redis cache] Redis connection failed: " . $e->getMessage());
            self::$connectionFailed = true;
            return null;
        }

        self::$client = $client;
        return self::$client;
    }

    public static function get($key) {
        $redis = self::client();
        if ($redis === null) {
            return null;
        }

        try {
            $payload = $redis->get($key);
        } catch (RedisException $e) {
            error_log("[ThreadIt Redis cache] Read failed for {$key}: " . $e->getMessage());
            return null;
        }

        if ($payload === false) {
            return null;
        }

        try {
            $value = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            error_log("[ThreadIt Redis cache] Invalid cached JSON for {$key}: " . $e->getMessage());
            self::delete([$key]);
            return null;
        }

        if (!is_array($value)) {
            error_log("[ThreadIt Redis cache] Unexpected cached value for {$key}; ignoring it.");
            self::delete([$key]);
            return null;
        }

        return $value;
    }

    public static function set($key, array $value, $ttl) {
        $redis = self::client();
        if ($redis === null) {
            return;
        }

        try {
            $payload = json_encode($value, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            error_log("[ThreadIt Redis cache] Could not encode {$key}: " . $e->getMessage());
            return;
        }

        try {
            if (!$redis->setex($key, $ttl, $payload)) {
                error_log("[ThreadIt Redis cache] Write failed for {$key}.");
            }
        } catch (RedisException $e) {
            error_log("[ThreadIt Redis cache] Write failed for {$key}: " . $e->getMessage());
        }
    }

    public static function delete(array $keys) {
        if (empty($keys)) {
            return;
        }

        $redis = self::client();
        if ($redis === null) {
            return;
        }

        try {
            if ($redis->del($keys) === false) {
                error_log("[ThreadIt Redis cache] Invalidation failed for: " . implode(", ", $keys));
            }
        } catch (RedisException $e) {
            error_log("[ThreadIt Redis cache] Invalidation failed for "
                . implode(", ", $keys) . ": " . $e->getMessage());
        }
    }

    public static function threadListKey() {
        return "threadit:v1:threads:list";
    }

    public static function threadKey($threadId) {
        return "threadit:v1:thread:" . (int)$threadId . ":detail";
    }

    public static function commentsKey($threadId) {
        return "threadit:v1:thread:" . (int)$threadId . ":comments";
    }

    public static function invalidateThreadList() {
        self::delete([self::threadListKey()]);
    }

    public static function invalidateThread($threadId) {
        self::delete([
            self::threadListKey(),
            self::threadKey($threadId)
        ]);
    }

    public static function invalidateComments($threadId) {
        self::delete([self::commentsKey($threadId)]);
    }

    public static function invalidateAllThreadData() {
        $redis = self::client();
        if ($redis === null) {
            return;
        }

        try {
            $iterator = null;
            $keysToDelete = [];
            do {
                $keys = $redis->scan($iterator, "threadit:v1:*", 100);
                if ($keys !== false && !empty($keys)) {
                    $keysToDelete = array_merge($keysToDelete, $keys);
                }
            } while ((int)$iterator !== 0);

            if (!empty($keysToDelete) && $redis->del($keysToDelete) === false) {
                error_log("[ThreadIt Redis cache] Full invalidation failed.");
            }
        } catch (RedisException $e) {
            error_log("[ThreadIt Redis cache] Full invalidation failed: " . $e->getMessage());
        }
    }
}
