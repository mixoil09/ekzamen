<?php
class ErrorHandler
{
    public static function init(): void
    {
        $logDir = __DIR__ . '/../../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }

        set_error_handler(function ($severity, $message, $file, $line) {
            self::log("Error [$severity]: $message in $file:$line");
            return true;
        });

        set_exception_handler(function ($e) {
            self::log('Uncaught exception: ' . $e->getMessage() . ' in ' .
                $e->getFile() . ':' . $e->getLine() . "\n" . $e->getTraceAsString());
            http_response_code(500);
            echo '<h1>500 — Внутренняя ошибка сервера</h1>';
        });

        register_shutdown_function(function () {
            $err = error_get_last();
            if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
                self::log('Fatal: ' . $err['message'] . ' in ' . $err['file'] . ':' . $err['line']);
            }
        });

        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        ini_set('error_log', $logDir . '/error.log');
    }

    public static function log(string $msg): void
    {
        $logDir = __DIR__ . '/../../logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        file_put_contents(
            $logDir . '/error.log',
            date('[Y-m-d H:i:s] ') . $msg . PHP_EOL,
            FILE_APPEND
        );
    }
}