<?php
session_start();

require_once("controller/UserController.php");

define("BASE_URL", $_SERVER["SCRIPT_NAME"] . "/");
define("ROOT_DIR", __DIR__ . "/");
$path = isset($_SERVER["PATH_INFO"]) ? trim($_SERVER["PATH_INFO"], "/") : "";

$urls_main = [
    "main" => function () {
        require_once("model/Thread.php");
        $threads = Thread::getAllThreads();
        ViewHelper::render("view/main.php", ["threads" => $threads]);
    },
    "" => function () {
        ViewHelper::redirect(BASE_URL . "main");
    }
];

$urls_user = [
    "user/login" => function () {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            UserController::login();
        } else {
            ViewHelper::render("view/user/login.php", [], "view/layout/layout-no-navbar.php");
        }
    },
    "user/register" => function () {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            UserController::register();
        } else {
            ViewHelper::render("view/user/register.php", [], "view/layout/layout-no-navbar.php");
        }
    },
    "user/logout" => function () {
        UserController::logout();
    },
    "user/profile" => function () {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET["qUser"])) {
            UserController::showProfile($_GET["qUser"]);
        } else {
            ViewHelper::render("view/alert.php", ["type" => "danger", "heading" => "Invalid Profile", "message" => "The user profile you are trying to access does not exist."]);
        }
    },
    "user/settings" => function () {
        if (isset($_SESSION["user"])) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                UserController::updateProfile();
            } else {
                ViewHelper::render("view/user/userSettings.php", [
                    "user" => $_SESSION["user"]
                ]);
            }
        } else {
            ViewHelper::redirect(BASE_URL . "user/login");
        }
    },
    "user/deleteAccount" => function () {
        if (isset($_SESSION["user"])) {
            UserController::deleteAccount();
        } else {
            ViewHelper::redirect(BASE_URL . "user/login");
        }
    }
];

$urls_thread = [
    "thread/add" => function () {
        require_once("controller/ThreadController.php");
        if (!isset($_SESSION["user"])) {
            ViewHelper::redirect(BASE_URL . "user/login");
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ThreadController::create();
        } else {
            ViewHelper::render("view/thread/threadAdd.php");
        }
    },
    "thread/show" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET["id"])) {
            ThreadController::showThread($_GET["id"]);
        } else {
            ViewHelper::render("view/alert.php", ["type" => "danger", "heading" => "Invalid Thread", "message" => "The thread you are trying to access does not exist."]);
        }
    },
    "thread/vote" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["thread_id"]) && isset($_POST["vote"])) {
            ThreadController::voteThread();
        } else {
            ViewHelper::render("view/alert.php", ["type" => "danger", "heading" => "Invalid Request", "message" => "Thread votes must be submitted from the thread page."]);
        }
    },
    "thread/delete" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["thread_id"])) {
            ThreadController::deleteThread();
        } else {
            ViewHelper::render("view/alert.php", ["type" => "danger", "heading" => "Invalid Request", "message" => "Threads can only be deleted through the thread page."]);
        }
    },
    "thread/ajax/vote" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ThreadController::ajaxVoteThread();
        } else {
            header('Content-Type: application/json');
            echo json_encode(["ok" => false, "error" => "Invalid request method."]);
        }
    }
];

$urls_comment = [
    "thread/comment" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["thread_id"])) {
            ThreadController::createComment();
        } else {
            ViewHelper::render("view/alert.php", ["type" => "danger", "heading" => "Invalid Request", "message" => "Comments must be posted from the thread page."]);
        }
    },
    "thread/comment/vote" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["comment_id"]) && isset($_POST["thread_id"]) && isset($_POST["vote"])) {
            ThreadController::voteComment();
        } else {
            ViewHelper::render("view/alert.php", ["type" => "danger", "heading" => "Invalid Request", "message" => "Comment votes must be submitted from the thread page."]);
        }
    },
    "thread/comment/delete" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["comment_id"])) {
            ThreadController::deleteComment();
        } else {
            ViewHelper::render("view/alert.php", ["type" => "danger", "heading" => "Invalid Request", "message" => "Comments can only be deleted from the thread page."]);
        }
    },
    "thread/ajax/comment" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ThreadController::ajaxCreateComment();
        } else {
            header('Content-Type: application/json');
            echo json_encode(["ok" => false, "error" => "Invalid request method."]);
        }
    },
    "thread/ajax/comment/vote" => function () {
        require_once("controller/ThreadController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ThreadController::ajaxVoteComment();
        } else {
            header('Content-Type: application/json');
            echo json_encode(["ok" => false, "error" => "Invalid request method."]);
        }
    }
];

$urls_search = [
    "search" => function () {
        require_once("controller/SearchController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            SearchController::search();
        } else {
            ViewHelper::render("view/alert.php", ["type" => "danger", "heading" => "Invalid Request", "message" => "Search requires GET." ]);
        }
    },
    "search/ajax" => function () {
        require_once("controller/SearchController.php");
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            SearchController::ajaxSearch();
        } else {
            header('Content-Type: application/json');
            echo json_encode(["ok" => false, "error" => "Invalid request method."]);
            exit();
        }
    }
];

$urls = array_merge($urls_main, $urls_user, $urls_thread, $urls_comment, $urls_search);

try {
    if (isset($urls[$path])) {
        $urls[$path]();
    } else {
        echo "No controller for '$path'";
    }
} catch (Exception $e) {
    ViewHelper::error400($e);
} finally {
    exit();
}