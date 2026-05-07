<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('papi_env_load')) {
	function papi_env_load()
	{
		$path = FCPATH.'.env';
		if ( ! is_file($path)) {
			return;
		}

		foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
			$line = trim($line);
			if ($line === '' || $line[0] === '#') {
				continue;
			}

			$parts = explode('=', $line, 2);
			if (count($parts) !== 2) {
				continue;
			}

			$key = trim($parts[0]);
			$value = trim($parts[1]);
			$value = trim($value, "\"'");

			if ($key !== '' && getenv($key) === false) {
				putenv($key.'='.$value);
				$_ENV[$key] = $value;
				$_SERVER[$key] = $value;
			}
		}
	}

	function papi_env($key, $default = null)
	{
		$value = getenv($key);
		return $value === false ? $default : $value;
	}
}

papi_env_load();
