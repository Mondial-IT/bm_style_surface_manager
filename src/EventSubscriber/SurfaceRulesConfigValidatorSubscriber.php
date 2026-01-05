<?php
# bm_style_surface_manager/src/EventSubscriber/SurfaceRulesConfigValidatorSubscriber.php

declare(strict_types=1);

namespace Drupal\bm_style_surface_manager\EventSubscriber;

use Drupal\Core\Config\ConfigEvents;
use Drupal\Core\Config\ConfigValueException;
use Drupal\Core\Config\ConfigCrudEvent;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class SurfaceRulesConfigValidatorSubscriber implements EventSubscriberInterface {

  private LoggerInterface $logger;

  /** @var string[] */
  private array $allowedTop = ['version', 'defaults', 'overrides', 'ignore'];

  public function __construct(LoggerInterface $logger) {
    $this->logger = $logger;
  }

  public static function getSubscribedEvents(): array {
    return [
      ConfigEvents::SAVE => ['onConfigSave', 100],
    ];
  }

  public function onConfigSave(ConfigCrudEvent $event): void {
    $name = $event->getConfig()->getName();

    if ($name !== 'bm_style_surface_manager.surface_rules' && !str_starts_with($name, 'bm_style_surface_manager.surface_rules_override.')) {
      return;
    }

    $data = $event->getConfig()->getRawData() ?? [];
    $errors = $this->validateRules($data);

    if ($errors !== []) {
      $msg = implode(' | ', $errors);
      $this->logger->error('Surface rules validation failed for "{name}": {msg}', ['name' => $name, 'msg' => $msg]);
      throw new ConfigValueException("Surface rules config \"$name\" is invalid: $msg");
    }
  }

  private function validateRules(array $rules): array {
    $errors = [];

    foreach (array_keys($rules) as $k) {
      if (!in_array($k, $this->allowedTop, true)) {
        $errors[] = "Unknown top-level key \"$k\"";
      }
    }

    if (!isset($rules['version']) || !is_int($rules['version'])) {
      $errors[] = 'Missing or invalid "version" (integer required)';
    }

    foreach (['defaults', 'overrides', 'ignore'] as $k) {
      if (isset($rules[$k]) && !is_array($rules[$k])) {
        $errors[] = "\"$k\" must be a mapping";
      }
    }

    $errors = array_merge($errors, $this->validateSurfaceValues($rules, ['defaults']));
    $errors = array_merge($errors, $this->validateSurfaceValues($rules, ['overrides']));

    return $errors;
  }

  private function validateSurfaceValues(array $rules, array $path): array {
    $node = $this->getPath($rules, $path);
    if ($node === null) {
      return [];
    }
    if (!is_array($node)) {
      return ['Invalid structure at ' . implode('.', $path)];
    }

    $errors = [];
    $stack = [[$path, $node]];

    while ($stack !== []) {
      [$p, $n] = array_pop($stack);

      if (is_array($n)) {
        foreach ($n as $k => $v) {
          if (!is_string($k)) {
            $errors[] = 'Non-string key at ' . implode('.', $p);
            continue;
          }
          $np = array_merge($p, [$k]);
          if (is_array($v)) {
            $stack[] = [$np, $v];
          }
          else {
            $sv = $v;
            if (is_string($sv) && ctype_digit($sv)) {
              $sv = (int) $sv;
            }
            if (!is_int($sv) || $sv < 0 || $sv > 4) {
              $errors[] = 'Invalid surface value at ' . implode('.', $np) . ' (expected int 0..4)';
            }
          }
        }
      }
    }

    return $errors;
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

}
