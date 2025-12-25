<?php
# bm_style_surface_manager/src/SurfaceResolver.php

declare(strict_types=1);

namespace Drupal\bm_style_surface_manager;

use Psr\Log\LoggerInterface;

final class SurfaceResolver {

  private SurfaceRulesProvider $provider;
  private LoggerInterface $logger;

  public function __construct(SurfaceRulesProvider $provider, LoggerInterface $logger) {
    $this->provider = $provider;
    $this->logger = $logger;
  }

  public function resolve(
    string $domain,
    string $key,
    ?string $subkey = null,
    ?string $themeName = null
  ): ?int {
    $rules = $this->provider->getRulesForTheme($themeName);

    if (!isset($rules['version'])) {
      return null;
    }

    $domainPath = $this->normalizeDomain($domain);

    if ($subkey !== null) {
      $compound = "{$key}:{$subkey}";
      $v =
        $this->getPath($rules, ['overrides', $domainPath, $compound])
        ?? $this->getPath($rules, ['defaults', $domainPath, $key, $subkey])
        ?? null;

      return $this->normalizeSurface($v);
    }

    $v =
      $this->getPath($rules, ['defaults', $domainPath, $key])
      ?? null;

    return $this->normalizeSurface($v);
  }

  private function normalizeDomain(string $domain): string {
    return str_replace('.', ':', trim($domain));
  }

  private function getPath(array $root, array $path): mixed {
    $cur = $root;
    foreach ($path as $seg) {
      if (!is_array($cur) || !array_key_exists($seg, $cur)) {
        return null;
      }
      $cur = $cur[$seg];
    }
    return $cur;
  }

  private function normalizeSurface(mixed $value): ?int {
    if ($value === null) {
      return null;
    }
    if (is_string($value) && ctype_digit($value)) {
      $value = (int) $value;
    }
    if (!is_int($value)) {
      return null;
    }
    if ($value < 0 || $value > 4) {
      return null;
    }
    return $value;
  }

}
