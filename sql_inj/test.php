<?php
$db = new Database();
$db->connect();

$db->addUser("Алексей', 'hacked@example.com'); DROP TABLE users; --", "hacker@example.com", "123456");  
print_r($db->getUsers());

$db->deleteUser("1 OR 1=1");  
print_r($db->getUsers());  

$db->addUser("Oleg", "oleg@example.com", "password");
print_r($db->getUserByEmail("oleg@example.com"));

$db->getUserByEmail("valid@example.com");
