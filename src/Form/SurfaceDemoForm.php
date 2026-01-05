<?php

declare(strict_types=1);

namespace Drupal\bm_style_surface_manager\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;

/**
 * Demo form to illustrate BM Style Surface Manager attributes.
 */
final class SurfaceDemoForm extends FormBase {

  public function getFormId(): string {
    return 'bm_style_surface_manager_demo_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#title'] = $this->t('Surface Manager Demo');
    // Attach a small demo CSS to make rows align and highlight attributes.
    $form['#attached']['library'][] = 'bm_style_surface_manager/demo';

    // Resolve surfaces for demo elements.
    $resolver = \Drupal::service('bm_style_surface_manager.surface_resolver');
    $formSurface = $resolver->resolve('form', 'form');
    $inputSurface = $resolver->resolve('form', 'element', 'input');
    $checkboxSurface = $resolver->resolve('form', 'element', 'checkbox');
    $actionsSurface = $resolver->resolve('form', 'element', 'button');
    $fieldsetSurface = $resolver->resolve('form', 'element', 'fieldset')
      ?? $resolver->resolve('container', 'fieldset');

    // Apply surface to the form wrapper if resolved.
    if ($formSurface !== null) {
      $form['#attributes']['class'] = array_merge($form['#attributes']['class'] ?? [], ['surface']);
      $form['#attributes']['data-surface'] = (string) $formSurface;
    }

    $form['intro'] = [
      '#type' => 'details',
      '#title' => $this->t('How surfaces are injected'),
      '#open' => TRUE,
      'body' => [
        '#markup' => Markup::create(
          '<p>This form renders common elements (fieldset, textfield, checkbox, button) so you can inspect the injected <code>class="surface"</code> and <code>data-surface</code> attributes added by BM Style Surface Manager preprocess hooks.</p>'
        ),
      ],
    ];

    $form['examples'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Example elements'),
      '#attributes' => ['class' => ['bm-style-surface-manager-demo']],
      'colors' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['bm-demo-colors', 'bm-style-surface-manager-demo-colors']],
        '#markup' => Markup::create('
          <label>Surface 1 <input type="color" data-surface-picker="--surface-1" value="#ffffff" /></label>
          <label>Surface 2 <input type="color" data-surface-picker="--surface-2" value="#f5f5f5" /></label>
          <label>Surface 3 <input type="color" data-surface-picker="--surface-3" value="#ededed" /></label>
          <label>Surface 4 <input type="color" data-surface-picker="--surface-4" value="#e0e0e0" /></label>
        '),
      ],
      'text' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['bm-demo-row']],
        'example' => [
          '#type' => 'textfield',
          '#title' => $this->t('Text field'),
          '#description' => $this->t('Inspect the wrapper to see surface attributes.'),
          '#wrapper_attributes' => $this->buildSurfaceAttributes($inputSurface),
        ],
        'note' => [
          '#markup' => Markup::create('<div class="bm-demo-note">Attributes added: <code>class="surface"</code> and <code>data-surface</code></div>'),
        ],
      ],
      'checkbox' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['bm-demo-row']],
        'example' => [
          '#type' => 'checkbox',
          '#title' => $this->t('Checkbox example'),
          '#wrapper_attributes' => $this->buildSurfaceAttributes($checkboxSurface),
        ],
        'note' => [
          '#markup' => Markup::create('<div class="bm-demo-note">Attributes added: <code>class="surface"</code> and <code>data-surface</code></div>'),
        ],
      ],
      'actions' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['bm-demo-row']],
        'example' => [
          '#type' => 'actions',
          'submit' => [
            '#type' => 'submit',
            '#value' => $this->t('Submit (no-op)'),
            '#attributes' => $this->buildSurfaceAttributes($actionsSurface),
          ],
        ],
        'note' => [
          '#markup' => Markup::create('<div class="bm-demo-note">Attributes added: <code>class="surface</code> and <code>data-surface</code> on form actions wrapper.</div>'),
        ],
      ],
      'nested_fieldset' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['bm-demo-row']],
        'example' => [
          '#type' => 'fieldset',
          '#title' => $this->t('Outer fieldset'),
          '#attributes' => $this->buildSurfaceAttributes($fieldsetSurface),
          'inner' => [
            '#type' => 'fieldset',
            '#title' => $this->t('Inner fieldset'),
            '#attributes' => $this->buildSurfaceAttributes($fieldsetSurface),
            'field' => [
              '#type' => 'textfield',
              '#title' => $this->t('Nested field'),
              '#wrapper_attributes' => $this->buildSurfaceAttributes($inputSurface),
            ],
          ],
        ],
        'note' => [
          '#markup' => Markup::create('<div class="bm-demo-note">Nested fieldsets and nested textfield: surfaces applied independently.</div>'),
        ],
      ],
    ];

    $form['notes'] = [
      '#markup' => Markup::create('<p>Blocks, view rows, form elements, and fieldsets gain <code>surface</code> class and <code>data-surface</code> when resolved by <code>bm_style_surface_manager.surface_resolver</code>. Inspect the DOM to verify.</p>'),
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->messenger()->addStatus($this->t('Submitted (demo only).'));
  }

  /**
   * Helper to build surface attributes.
   */
  private function buildSurfaceAttributes(?int $surface): array {
    if ($surface === null) {
      return [];
    }
    return [
      'class' => ['surface'],
      'data-surface' => $surface,
    ];
  }

}
