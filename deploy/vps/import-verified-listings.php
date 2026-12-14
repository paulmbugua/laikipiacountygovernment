<?php

declare(strict_types=1);

use Drupal\Component\Serialization\Yaml;
use Drupal\Core\DrupalKernel;
use Drupal\user\Entity\User;
use Symfony\Component\HttpFoundation\Request;

// Run from the Drupal web root. Imports reviewed English starter records and
// leaves Kiswahili titles as drafts for a county editor to complete and review.
if (PHP_SAPI !== 'cli' || !isset($argv[1])) {
  throw new RuntimeException('Supply the path to the verified listings YAML.');
}
$loader = require 'autoload.php';
$records = Yaml::decode(file_get_contents($argv[1]));
$request = Request::create('https://laikipiacountygovernment.co.ke/');
$kernel = DrupalKernel::createFromRequest($request, $loader, 'prod');
$kernel->boot();
$kernel->preHandle($request);
$storage = \Drupal::entityTypeManager()->getStorage('node');
$switcher = \Drupal::service('account_switcher');
$switcher->switchTo(User::load(1));

try {
  foreach ($records as $record) {
    $type = $record['type'];
    $source = $record['source'];
    $existing = $storage->getQuery()->accessCheck(FALSE)
      ->condition('type', $type)
      ->condition('field_source_url.uri', $source)
      ->range(0, 1)
      ->execute();
    if ($existing) {
      continue;
    }
    $fields = [
      'type' => $type,
      'title' => $record['title'],
      'langcode' => 'en',
      'uid' => 1,
      'field_source_url' => ['uri' => $source],
      'field_verified_on' => '2026-12-14',
    ];
    $summary_field = match ($type) {
      'department' => 'field_mandate',
      'citizen_service' => 'field_service_summary',
      'project' => 'field_project_summary',
      'tender' => NULL,
    };
    if ($summary_field) {
      $fields[$summary_field] = ['value' => $record['summary'], 'format' => 'plain_text'];
    }
    if ($type === 'citizen_service') {
      $fields['field_official_url'] = ['uri' => $source];
    }
    if ($type === 'tender') {
      $fields['field_reference_number'] = $record['reference'];
      $fields['field_issue_date'] = $record['issue'];
      $fields['field_closing_date'] = $record['closing'];
    }
    $node = $storage->create($fields);
    foreach (['draft', 'needs_review', 'published'] as $state) {
      $node->set('moderation_state', $state);
      if (($errors = $node->validate())->count()) {
        throw new RuntimeException((string) $errors);
      }
      $node->save();
    }
    $translation = $node->addTranslation('sw', ['title' => $record['sw_title'], 'status' => 0]);
    if ($summary_field) {
      $translation->set($summary_field, NULL);
    }
    $translation->set('moderation_state', 'draft');
    if (($errors = $translation->validate())->count()) {
      throw new RuntimeException((string) $errors);
    }
    $translation->save();
    echo $type, ': ', $node->id(), PHP_EOL;
  }
}
finally {
  $switcher->switchBack();
}
