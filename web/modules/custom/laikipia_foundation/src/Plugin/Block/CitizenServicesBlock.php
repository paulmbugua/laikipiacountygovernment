<?php

namespace Drupal\laikipia_foundation\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Provides the portal's citizen services shortcut block.
 *
 * @Block(
 *   id = "laikipia_citizen_services",
 *   admin_label = @Translation("Laikipia citizen services"),
 *   category = @Translation("Laikipia")
 * )
 */
final class CitizenServicesBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $items = [
      ['title' => $this->t('Citizen services'), 'description' => $this->t('Find county services, requirements and official application links.'), 'url' => '/citizen-services'],
      ['title' => $this->t('Departments'), 'description' => $this->t('Browse verified county departments and their responsibilities.'), 'url' => '/departments'],
      ['title' => $this->t('Tenders and procurement'), 'description' => $this->t('View published procurement notices and supporting documents.'), 'url' => '/tenders'],
      ['title' => $this->t('Development projects'), 'description' => $this->t('Explore verified projects by sector, location and department.'), 'url' => '/projects'],
    ];
    return [
      '#theme' => 'item_list',
      '#title' => $this->t('Explore the county portal'),
      '#items' => array_map(static fn (array $item): array => [
        '#markup' => '<a class="service-card" href="' . htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') . '"><strong>' . htmlspecialchars((string) $item['title'], ENT_QUOTES, 'UTF-8') . '</strong><span>' . htmlspecialchars((string) $item['description'], ENT_QUOTES, 'UTF-8') . '</span></a>',
      ], $items),
      '#attributes' => ['class' => ['laikipia-service-grid']],
      '#cache' => ['max-age' => 0],
    ];
  }

}
