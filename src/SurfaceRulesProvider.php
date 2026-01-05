<?php
# bm_style_surface_manager/src/SurfaceRulesProvider.php

declare(strict_types=1);

namespace Drupal\bm_style_surface_manager;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Theme\ThemeManagerInterface;
use Psr\Log\LoggerInterface;

final class SurfaceRulesProvider {



  /** @var array<string, array> */
  private array $cache = [];

  private ConfigFactoryInterface $configFactory;
  private ThemeManagerInterface $themeManager;
  private LoggerInterface $logger;

  public function __construct(
    ConfigFactoryInterface $configFactory,
    ThemeManagerInterface $themeManager,
    LoggerInterface $logger
  ) {
    $this->configFactory = $configFactory;
    $this->themeManager = $themeManager;
    $this->logger = $logger;
  }

  public function getBaseRules(): array {
    $raw = $this->configFactory->get('bm_style_surface_manager.surface_rules')->getRawData() ?? [];
    if (empty($raw)) {
      // Fallback defaults when config is absent (e.g., module installed without importing config).
      $raw = [
        'version' => 1,
        'defaults' => [
          'page' => [
            'html' => 0,
            'body' => 0,
          ],
          'container' => [
            'region' => [
              'header' => 0,
              'content' => 1,
              'sidebar' => 1,
              'footer' => 0,
            ],
            'block' => 1,
            'view' => 2,
            'view_row' => 2,
            'fieldset' => 2,
          ],
          'form' => [
            'form' => 1,
            'element' => [
              'fieldset' => 2,
              'input' => 4,
              'select' => 4,
              'textarea' => 4,
              'button' => 4,
            ],
          ],
          'overlay' => [
            'modal' => 4,
            'dropdown' => 4,
            'popover' => 4,
          ],
        ],
        'ignore' => [
          'container' => [
            'block' => [
              'header' => true,
            ],
            'region' => [
              'header' => true,
            ],
          ],
        ],
      ];
      $this->logger->warning('bm_style_surface_manager.surface_rules config is missing; using fallback defaults.');
    }
    return $raw;
  }

  public function getThemeOverrideRules(string $themeName): array {
    $name = "bm_style_surface_manager.surface_rules_override.$themeName";
    $config = $this->configFactory->get($name);
    return $config ? ($config->getRawData() ?? []) : [];
  }

  public function getRulesForTheme(?string $themeName = null): array {
    $themeName ??= $this->themeManager->getActiveTheme()->getName();

    if (isset($this->cache[$themeName])) {
      return $this->cache[$themeName];
    }

    $base = $this->getBaseRules();
    $override = $this->getThemeOverrideRules($themeName);

    $rules = $this->deepMergeRules($base, $override);

    if (!isset($rules['version'])) {
      $this->logger->warning('Resolved surface rules missing version for theme "{theme}".', ['theme' => $themeName]);
    }

    $this->cache[$themeName] = $rules;
    return $rules;
  }

  private function deepMergeRules(array $base, array $override): array {
    if ($override === []) {
      return $base;
    }

    $out = $base;

    foreach (['defaults', 'overrides', 'ignore'] as $top) {
      $out[$top] ??= [];
      if (!isset($override[$top]) || !is_array($override[$top])) {
        continue;
      }
      $out[$top] = $this->deepMerge($out[$top], $override[$top]);
    }

    if (isset($override['version']) && is_int($override['version'])) {
      $out['version'] = $override['version'];
    }

    return $out;
  }

  private function deepMerge(array $a, array $b): array {
    foreach ($b as $k => $v) {
      if (is_array($v) && isset($a[$k]) && is_array($a[$k])) {
        $a[$k] = $this->deepMerge($a[$k], $v);
      }
      else {
        $a[$k] = $v;
      }
    }
    return $a;
  }

}
