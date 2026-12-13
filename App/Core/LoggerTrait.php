<?php
namespace App\Core;

trait LoggerTrait {
    public function logActivity($message) {
        $timestamp = date('Y-m-d H:i:s');
        error_log("[LOG $timestamp]: $message"); // writes to PHP error log
        echo "[LOG $timestamp]: $message<br>";
    }
}
