<?php

namespace Drupal\laikipia_foundation\Controller;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Language\LanguageInterface;
use Drupal\Core\Url;

/**
 * Lists published county records in the requested language.
 */
final class CatalogController extends ControllerBase {

  public function listing(string $bundle): array {
    $languageManager = \Drupal::languageManager();
    $langcode = $languageManager->getCurrentLanguage(LanguageInterface::TYPE_CONTENT)->getId();
    $titles = [
      'citizen_service' => ['Citizen services', 'Huduma kwa wananchi'],
      'department' => ['County departments', 'Idara za kaunti'],
      'tender' => ['Tenders and procurement', 'Zabuni na ununuzi'],
      'project' => ['Development projects', 'Miradi ya maendeleo'],
    ];
    $summaryFields = [
      'citizen_service' => 'field_service_summary',
      'department' => 'field_mandate',
      'tender' => 'field_reference_number',
      'project' => 'field_project_summary',
    ];
    $sources = [
      'citizen_service' => 'https://laikipiapay.com/',
      'department' => 'https://laikipia.go.ke/laikipia-home-porta/',
      'tender' => 'https://laikipia.go.ke/tenders/',
      'project' => 'https://projects.laikipia.go.ke/',
    ];

    $storage = $this->entityTypeManager()->getStorage('node');
    $ids = $storage->getQuery()
      ->accessCheck(TRUE)
      ->condition('type', $bundle)
      ->condition('langcode', $langcode)
      ->condition('status', 1, '=', $langcode)
      ->sort('changed', 'DESC', $langcode)
      ->sort('nid')
      ->pager(12)
      ->execute();
    $cache = (new CacheableMetadata())
      ->setCacheTags(['node_list:' . $bundle, 'config:language.entity.' . $langcode])
      ->setCacheContexts(['languages:language_content', 'languages:language_interface', 'user.permissions', 'user.node_grants:view', 'url.query_args:page']);
    $records = [];
    foreach ($storage->loadMultiple($ids) as $node) {
      $cache->addCacheableDependency($node);
      if (!$node->hasTranslation($langcode)) {
        continue;
      }
      $translation = $node->getTranslation($langcode);
      $access = $translation->access('view', $this->currentUser(), TRUE);
      $cache->addCacheableDependency($access);
      if (!$translation->isPublished() || !$access->isAllowed()) {
        continue;
      }
      $field = $translation->get($summaryFields[$bundle]);
      $records[] = [
        'label' => $translation->toLink(NULL, 'canonical', ['language' => $translation->language()])->toRenderable(),
        'summary' => $field->isEmpty() ? NULL : $field->view(['label' => 'hidden']),
        'closing' => $bundle === 'tender' && !$translation->get('field_closing_date')->isEmpty()
          ? $translation->get('field_closing_date')->view(['label' => 'above', 'type' => 'datetime_default', 'settings' => ['format_type' => 'html_date']])
          : NULL,
      ];
    }

    $switch = [];
    foreach (['en' => 'English', 'sw' => 'Kiswahili'] as $code => $label) {
      if ($language = $languageManager->getLanguage($code)) {
        $switch[] = [
          '#type' => 'link',
          '#title' => $label,
          '#url' => Url::fromRoute('<current>', [], ['language' => $language, 'attributes' => ['hreflang' => $code, 'aria-current' => $code === $langcode ? 'page' : 'false']]),
        ];
        $cache->addCacheableDependency($language);
      }
    }

    $isSwahili = $langcode === 'sw';
    $title = $titles[$bundle][$isSwahili ? 1 : 0];
    $build = [
      '#theme' => 'laikipia_catalog',
      '#title' => $title,
      '#heading' => $title,
      '#records' => $records,
      '#switch' => $switch,
      '#empty_message' => $isSwahili ? 'Hakuna rekodi zilizochapishwa kwa Kiswahili bado.' : 'There are no published records in English yet.',
      '#source' => [
        '#type' => 'link',
        '#title' => $isSwahili ? 'Fungua chanzo cha kaunti' : 'Open the county source',
        '#url' => Url::fromUri($sources[$bundle]),
      ],
      '#pager' => ['#type' => 'pager'],
    ];
    $cache->applyTo($build);
    return $build;
  }

}
