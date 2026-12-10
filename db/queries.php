<?php

function getAllStudents(): ?array
{
    global $pdo;
    try {
        return $pdo->query('SELECT first_name, last_name FROM students')->fetchAll();
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
    return null;
}