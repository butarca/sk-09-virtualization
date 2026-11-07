<?php

require_once("model/DBInit.php");
require_once("model/RedisCache.php");

class Comment {

    public static function getCommentsByThreadId($thread_id) {
        $cacheKey = RedisCache::commentsKey($thread_id);
        $cached = RedisCache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        $db = DBInit::getInstance();
        $stmt = $db->prepare("SELECT comments.*, users.username AS author_username,
                /*COALESCE((SELECT SUM(value) FROM comment_votes WHERE comment_votes.comment_id = comments.id), 0) AS vote_total,*/
                COALESCE((SELECT SUM(CASE WHEN value = 1 THEN 1 ELSE 0 END) FROM comment_votes WHERE comment_votes.comment_id = comments.id), 0) AS vote_plus,
                COALESCE((SELECT SUM(CASE WHEN value = -1 THEN 1 ELSE 0 END) FROM comment_votes WHERE comment_votes.comment_id = comments.id), 0) AS vote_minus
            FROM comments
            JOIN users ON comments.user_id = users.id
            WHERE comments.thread_id = :thread_id
            ORDER BY created_at ASC");
        $stmt->execute(array(":thread_id" => $thread_id));
        $comments = $stmt->fetchAll();
        RedisCache::set($cacheKey, $comments, 30);
        return $comments;
    }

    public static function createComment($content, $user_id, $thread_id) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("INSERT INTO comments (content, user_id, thread_id) VALUES (:content, :user_id, :thread_id)");
        $stmt->execute(array(
            ":content" => $content,
            ":user_id" => $user_id,
            ":thread_id" => $thread_id
        ));
        RedisCache::invalidateComments($thread_id);
        return self::getCommentById($db->lastInsertId());
    }

    public static function getCommentById($id) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("SELECT comments.*, users.username AS author_username,
                /*COALESCE((SELECT SUM(value) FROM comment_votes WHERE comment_votes.comment_id = comments.id), 0) AS vote_total,*/
                COALESCE((SELECT SUM(CASE WHEN value = 1 THEN 1 ELSE 0 END) FROM comment_votes WHERE comment_votes.comment_id = comments.id), 0) AS vote_plus,
                COALESCE((SELECT SUM(CASE WHEN value = -1 THEN 1 ELSE 0 END) FROM comment_votes WHERE comment_votes.comment_id = comments.id), 0) AS vote_minus
            FROM comments
            JOIN users ON comments.user_id = users.id
            WHERE comments.id = :id");
        $stmt->execute(array(":id" => $id));
        return $stmt->fetch();
    }

    public static function getCommentVoteByUser($comment_id, $user_id) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("SELECT value FROM comment_votes WHERE comment_id = :comment_id AND user_id = :user_id");
        $stmt->execute(array(
            ":comment_id" => $comment_id,
            ":user_id" => $user_id
        ));
        $row = $stmt->fetch();
        return $row ? (int)$row["value"] : 0;
    }

    public static function voteComment($comment_id, $user_id, $value) {
        if ($value !== 1 && $value !== -1) {
            return;
        }

        $db = DBInit::getInstance();
        $stmt = $db->prepare("SELECT comments.thread_id, comment_votes.id, comment_votes.value
            FROM comments
            LEFT JOIN comment_votes
                ON comment_votes.comment_id = comments.id
                AND comment_votes.user_id = :user_id
            WHERE comments.id = :comment_id");
        $stmt->execute(array(
            ":user_id" => $user_id,
            ":comment_id" => $comment_id
        ));
        $existing = $stmt->fetch();

        if (!$existing) {
            return;
        }

        if ($existing["id"] !== null) {
            if ((int)$existing["value"] === $value) {
                $delete = $db->prepare("DELETE FROM comment_votes WHERE id = :id");
                $delete->execute(array(":id" => $existing["id"]));
            } else {
                $update = $db->prepare("UPDATE comment_votes SET value = :value WHERE id = :id");
                $update->execute(array(
                    ":value" => $value,
                    ":id" => $existing["id"]
                ));
            }
        } else {
            $insert = $db->prepare("INSERT INTO comment_votes (comment_id, user_id, value) VALUES (:comment_id, :user_id, :value)");
            $insert->execute(array(
                ":comment_id" => $comment_id,
                ":user_id" => $user_id,
                ":value" => $value
            ));
        }

        RedisCache::invalidateComments($existing["thread_id"]);
    }

    public static function deleteComment($id, $thread_id) {
        $db = DBInit::getInstance();
        $stmt = $db->prepare("DELETE FROM comments WHERE id = :id");
        $stmt->execute(array(":id" => $id));
        RedisCache::invalidateComments($thread_id);
    }
}