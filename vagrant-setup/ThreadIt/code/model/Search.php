<?php

require_once("model/DBInit.php");

class Search {

    public static function searchThreads($q) {
        $db = DBInit::getInstance();
        $like = '%' . $q . '%';

        $stmt = $db->prepare(
            "SELECT threads.*, users.username AS author_username,
                    COALESCE((SELECT SUM(value) FROM thread_votes WHERE thread_votes.thread_id = threads.id), 0) AS vote_total,
                    COALESCE((SELECT SUM(CASE WHEN value = 1 THEN 1 ELSE 0 END) FROM thread_votes WHERE thread_votes.thread_id = threads.id), 0) AS vote_plus,
                    COALESCE((SELECT SUM(CASE WHEN value = -1 THEN 1 ELSE 0 END) FROM thread_votes WHERE thread_votes.thread_id = threads.id), 0) AS vote_minus
             FROM threads
             JOIN users ON threads.user_id = users.id
             WHERE threads.title LIKE :like OR users.username LIKE :like
             ORDER BY threads.created_at DESC"
        );

        $stmt->execute([":like" => $like]);
        return $stmt->fetchAll();
    }
}

