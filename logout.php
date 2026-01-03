<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Logout</title>
  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }
    .container {
      max-width: 500px;
      margin: 120px auto;
      background: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 