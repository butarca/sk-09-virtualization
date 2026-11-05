<?php

require_once("model/Search.php");
require_once("model/Thread.php");

class SearchController {

    public static function search() {
        $q = trim($_GET['q'] ?? '');

        if ($q === '') {
            ViewHelper::render("view/main.php", ["threads" => []]);
            return;
        }

        $results = Search::searchThreads($q);
        ViewHelper::render("view/main.php", ["threads" => $results, "search_query" => $q]);
    }

    public static function ajaxSearch() {
        header('Content-Type: application/json');

        $q = trim($_GET['q'] ?? '');
        if ($q === '') {
            echo json_encode(["ok" => false, "error" => "Query is required."]);
            exit();

        }
        $results = Search::searchThreads($q);

        ob_start();
        ViewHelper::render("view/main.php", ["threads" => $results, "search_query" => $q]);
        $pageHtml = ob_get_clean();

        echo json_encode(["ok" => true, "pageHtml" => $pageHtml]);
        exit();
    }
}

