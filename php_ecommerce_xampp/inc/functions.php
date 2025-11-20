<?php
function is_logged_in(){
    return !empty($_SESSION['user']);
}
function current_user(){
    return $_SESSION['user'] ?? null;
}
function require_role($roles = []){
    if(!is_logged_in() || !in_array($_SESSION['user']['role'], (array)$roles)){
        header('Location: login.php');
        exit;
    }
}
