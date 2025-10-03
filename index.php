<?php

header('Access-Control-Allow-Origin: http://localhost:5173');

$tasks = [
  [
    'id' => 1,
    'title' => 'smth task 1 (back)',
    'status' => 'pending',
  ],

  [
    'id' => 2,
    'title' => 'smth task 2 (back)',
    'status' => 'inProgress',
  ],
  [
    'id' => 3,
    'title' => 'smth task 3 (back)',
    'status' => 'inProgress',
  ],

  [
    'id' => 4,
    'title' => 'smth task 4 (back)',
    'status' => 'done',
  ],
  [
    'id' => 5,
    'title' => 'smth task 5 (back)',
    'status' => 'done',
  ],
];

echo json_encode($tasks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);