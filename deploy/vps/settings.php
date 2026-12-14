<?php

declare(strict_types=1);

$databaseUrl = getenv('DRUPAL_DATABASE_URL') ?: '';
$database = parse_url($databaseUrl);

if (!$database || empty($database['host']) || empty($database['user']) || empty($database['pass'])) {
  throw new RuntimeException('DRUPAL_DATABASE_URL is not configured.');
}

$databases['default']['default'] = [
  'database' => ltrim((string) ($database['path'] ?? ''), '/'),
  'username' => (string) $database['user'],
  'password' => (string) $database['pass'],
  'host' => (string) $database['host'],
  'port' => (string) ($database['port'] ?? 3306),
  'driver' => 'mysql',
  'namespace' => 'Drupal\\mysql\\Driver\\Database\\mysql',
  'autoload' => 'core/modules/mysql/src/Driver/Database/mysql/',
];

$settings['hash_salt'] = getenv('DRUPAL_HASH_SALT') ?: '';
$settings['config_sync_directory'] = '/var/www/config/sync';
$settings['file_public_path'] = 'sites/default/files';
$settings['file_private_path'] = '/var/www/private';

$settings['trusted_host_patterns'] = [
  '^laikipiacountygovernment\\.co\\.ke$',
  '^admin\\.laikipiacountygovernment\\.co\\.ke$',
];

$settings['reverse_proxy'] = TRUE;
$settings['reverse_proxy_addresses'] = [
  '127.0.0.1',
];

$settings['config_exclude_modules'] = [
  'devel',
  'stage_file_proxy',
];

