<?php
# bm_style_surface_manager/src/Form/SurfaceRulesReadonlyForm.php

declare(strict_types=1);

namespace Drupal\bm_style_surface_manager\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\bm_style_surface_manager\SurfaceRulesProvider;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Yaml\Yaml;

final class SurfaceRulesReadonlyForm extends FormBase {

  private SurfaceRulesProvider $provider;

  public static function create(ContainerInterface $container): self {
    $self = new self();
    $self->provider = $container->get('bm_style_surface_manager.surface_rules_provider');
    return $self;
  }

  public function getFormId(): string {
    return 'bm_style_surface_manager_surface_rules_readonly_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state, ?string $theme = null): array {
    $themeName = $theme ?: null;

    $base = $this->provider->getBaseRules();
    $override = $themeName ? $this->provider->getThemeOverrideRules($themeName) : [];
    $resolved = $this->provider->getRulesForTheme($themeName);

    $form['theme'] = [
      '#type' => 'item',
      '#title' => $this->t('Theme'),
      '#markup' => $themeName ? $this->t('@t', ['@t' => $themeName]) : $this->t('Active theme'),
    ];

    $form['base'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Base rules (read-only)'),
      '#default_value' => Yaml::dump($base, 12, 2),
      '#disabled' => true,
      '#rows' => 18,
    ];

    $form['override'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Theme override (read-only)'),
      '#default_value' => Yaml::dump($override, 12, 2),
      '#disabled' => true,
      '#rows' => 12,
    ];

    $form['resolved'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Resolved rules (read-only)'),
      '#default_value' => Yaml::dump($resolved, 12, 2),
      '#disabled' => true,
      '#rows' => 18,
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {}

}
