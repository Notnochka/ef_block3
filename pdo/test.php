<?php
$db = new Database();
$db->connect();

$db->addUser("Тест", "test@example.com");
$users = $db->getUsers();
$testId = $users[0]['id'] ?? 1;

$db->deleteUser($testId);
print_r($db->getUsers());
