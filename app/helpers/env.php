<?php

/**
 * Lightweight environment variable loader for native PHP.
 *
 * Reads a .env file and populates $_ENV and putenv() so values
 * are accessible via env() throughout the application. Designed
 * to run on shared hosting (cPanel) without Composer or external
 * dependencies.
 */

/**
 * Load environment variables from a .env file into $_ENV and putenv().
 *
 * Parses each line as KEY=VALUE, ignoring comments (#) and blank lines.
 * Strips surrounding quotes from values. Does not overwrite variables
 * that are already set by the server environment.
 *
 * @param string $path Absolute path to the .env file.
 * @return void
 */
function loadEnv(string $path): void
{
    if (!file_exists($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $separatorPos = strpos($line, '=');
        if ($separatorPos === false) {
            continue;
        }

        $key = trim(substr($line, 0, $separatorPos));
        $value = trim(substr($line, $separatorPos + 1));

        $value = trim($value, '"\'');

        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

/**
 * Retrieve an environment variable with an optional fallback default.
 *
 * Checks $_ENV first, then falls back to getenv(). Returns the
 * default value if the variable is not defined in either source.
 *
 * @param string $key     The environment variable name.
 * @param mixed  $default The fallback value if the variable is not set.
 * @return mixed The environment variable value or the default.
 */
function env(string $key, mixed $default = null): mixed
{
    if (array_key_exists($key, $_ENV)) {
        return $_ENV[$key];
    }

    $value = getenv($key);

    return $value !== false ? $value : $default;
}
