<?php
# bm_style_surface_manager/src/Form/SurfaceRulesReadonlyForm.php

declare(strict_types=1);

namespace Drupal\bm_style_surface_manager\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\bm_style_surface_manager\SurfaceRulesProvider;
use Drupal\Core\Config\ConfigManagerInterface;
use Drupal\Core\Config\FileStorage;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Yaml\Yaml;

final class SurfaceRulesReadonlyForm extends FormBase {

  private SurfaceRulesProvider $provider;
  private ConfigManagerInterface $configManager;

  public static function create(ContainerInterface $container): self {
    $self = new self();
    $self->provider = $container->get('bm_style_surface_manager.surface_rules_provider');
    $self->configManager = $container->get('config.manager');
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

    $form['#prefix'] = '<div id="bm-surface-rules-wrapper">';
    $form['#suffix'] = '</div>';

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

    $form['reload'] = [
      '#type' => 'submit',
      '#value' => $this->t('Reload rules from storage'),
      '#ajax' => [
        'callback' => '::reloadAjax',
        'wrapper' => 'bm-surface-rules-wrapper',
      ],
      '#submit' => ['::reloadSubmit'],
      '#limit_validation_errors' => [],
    ];

    return $form;
  }

  /**
   * Ajax callback to refresh the form output.
   */
  public function reloadAjax(array &$form, FormStateInterface $form_state): array {
    return $form;
  }

  /**
   * Submit handler to re-import config (full import) and rebuild.
   */
  public function reloadSubmit(array &$form, FormStateInterface $form_state): void {
    $sync = \Drupal::service('config.storage.sync');
    $data = $sync->read('bm_style_surface_manager.surface_rules');

    // Fallback to module default config if sync is empty.
    if (empty($data)) {
      $module_path = \Drupal::service('extension.list.module')->getPath('bm_style_surface_manager');
      $default_storage = new FileStorage($module_path . '/config/install');
      $data = $default_storage->read('bm_style_surface_manager.surface_rules');
    }

    if (empty($data)) {
      $this->messenger()->addError($this->t('No surface rules found in the sync or default configuration.'));
      $form_state->setRebuild(TRUE);
      return;
    }

    // Overwrite active configuration with the synced definition.
    $editable = $this->configFactory()->getEditable('bm_style_surface_manager.surface_rules');
    $editable->setData($data)->save();

    $this->messenger()->addStatus($this->t('Surface rules reloaded from configuration (sync if present, otherwise module defaults).'));
    $form_state->setRebuild(TRUE);
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {}

}
