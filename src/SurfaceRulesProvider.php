<?php
# bm_style_surface_manager/src/SurfaceRulesProvider.php

declare(strict_types=1);

namespace Drupal\bm_style_surface_manager;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Extension\ThemeManagerInterface;
use Psr\Log\LoggerInterface;

final class SurfaceRulesProvider {

  private ConfigFactoryInterface $configFactory;
  private ThemeManagerInterface $themeManager;
  private LoggerInterface $logger;

  /** @var array<string, array> */
  private array $cache = [];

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
    return $this->configFactory->get('bm_style_surface_manager.surface_rules')->getRawData() ?? [];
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

    foreach (['defaults', 'overrides'] as $top) {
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
