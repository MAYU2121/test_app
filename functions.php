<?php
require_once('connection.php');

function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function createData($post)
{
    createTodoData($post['content']);
}

function getTodoList()
{
    return getAllRecords();
}
