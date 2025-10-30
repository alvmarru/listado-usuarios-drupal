<?php

namespace Drupal\listado_usuarios\Form;

use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\ReplaceCommand;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\listado_usuarios\Service\UserApiClient;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Formulario con filtros y resultados paginados vía AJAX.
 */
class ListadoUsuariosSearchForm extends FormBase
{

  const PER_PAGE = 5;
  const WRAPPER_ID = 'listado-usuarios-results-wrapper';

  /**
   * Cliente que simula la llamada POST para obtener usuarios.
   */
  protected UserApiClient $api;

  /**
   * Inyección desde el contenedor.
   */
  public static function create(ContainerInterface $container): static
  {
    $instance = new static();
    $instance->api = $container->get('listado_usuarios.api_client');
    return $instance;
  }

  public function getFormId(): string
  {
    return 'listado_usuarios_search_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array
  {
    $page = (int) ($form_state->get('page') ?? 0);

    $form['title'] = [
      '#type' => 'html_tag',
      '#tag' => 'h2',
      '#value' => $this->t('Búsqueda de Usuario'),
      '#attributes' => ['class' => ['listado-usuarios-heading', 'mb-3']],
    ];

    $form['filters'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['listado-usuarios-filters', 'mb-4']],
    ];

    $form['filters']['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Nombre'),
      '#default_value' => (string) $form_state->getValue('name', ''),
      '#size' => 20,
    ];

    $form['filters']['surname'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Apellidos'),
      '#default_value' => (string) $form_state->getValue('surname', ''),
      '#size' => 20,
      '#description' => $this->t('Busca en primer y segundo apellido.'),
    ];

    $form['filters']['email'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Correo electrónico'),
      '#default_value' => (string) $form_state->getValue('email', ''),
      '#size' => 25,
    ];

    // Botón Buscar (AJAX).
    $form['filters']['actions'] = ['#type' => 'actions'];
    $form['filters']['actions']['search'] = [
      '#type' => 'submit',
      '#value' => $this->t('Buscar'),
      '#ajax' => [
        'callback' => '::ajaxRefresh',
        'wrapper' => self::WRAPPER_ID,
      ],
      '#submit' => ['::submitSearch'],
    ];

    // Contenedor de resultados (wrapper para AJAX).
    $form['results'] = [
      '#type' => 'container',
      '#attributes' => ['id' => self::WRAPPER_ID],
    ];

    $form['results']['title'] = [
      '#type' => 'html_tag',
      '#tag' => 'h2',
      '#value' => $this->t('Listado de usuarios'),
      '#attributes' => ['class' => ['listado-usuarios-heading', 'mb-3']],
    ];

    // Construcción de resultados vía "API" simulada.
    $payload = [
      'name' => (string) $form_state->getValue('name', ''),
      'surname' => (string) $form_state->getValue('surname', ''),
      'email' => (string) $form_state->getValue('email', ''),
      'page' => $page,
      'per_page' => self::PER_PAGE,
    ];
    $response = $this->api->fetchUsers($payload);

    $rows = [];
    foreach ($response['usuarios'] as $u) {
      $rows[] = [
        'data' => [
          ['data' => $u['username'] ?? ''],
          ['data' => $u['name']],
          ['data' => $u['surname1']],
          ['data' => $u['surname2']],
          ['data' => $u['email']],
        ],
      ];
    }

    $form['results']['table'] = [
      '#type' => 'table',
      '#header' => [
        $this->t('Nombre de usuario'),
        $this->t('Nombre'),
        $this->t('Apellido 1'),
        $this->t('Apellido 2'),
        $this->t('Correo electrónico'),
      ],
      '#rows' => $rows,
      '#empty' => $this->t('No hay resultados.'),
    ];

    // Paginador custom (AJAX).
    $form['results']['pager'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['listado-usuarios-pager', 'mt-3']],
    ];

    $total = (int) $response['total'];
    $perPage = (int) $response['per_page'];
    $totalPages = max(1, (int) ceil($total / $perPage));

    // Prev
    $form['results']['pager']['prev'] = [
      '#type' => 'submit',
      '#value' => $this->t('« Anterior'),
      '#name' => 'pager_prev',
      '#disabled' => $page <= 0,
      '#ajax' => ['callback' => '::ajaxRefresh', 'wrapper' => self::WRAPPER_ID],
      '#submit' => ['::submitPagerPrev'],
    ];

    // Números
    $form['results']['pager']['pages'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['inline-block', 'mx-2']],
    ];
    for ($i = 0; $i < $totalPages; $i++) {
      $form['results']['pager']['pages']["p_$i"] = [
        '#type' => 'submit',
        '#value' => (string) ($i + 1),
        '#name' => "pager_$i",
        '#attributes' => ['class' => $i === $page ? ['is-active'] : []],
        '#ajax' => ['callback' => '::ajaxRefresh', 'wrapper' => self::WRAPPER_ID],
        '#submit' => ['::submitPagerNumber'],
        '#limit_validation_errors' => [],
        '#page_target' => $i,
      ];
    }

    // Next
    $form['results']['pager']['next'] = [
      '#type' => 'submit',
      '#value' => $this->t('Siguiente »'),
      '#name' => 'pager_next',
      '#disabled' => $page >= ($totalPages - 1),
      '#ajax' => ['callback' => '::ajaxRefresh', 'wrapper' => self::WRAPPER_ID],
      '#submit' => ['::submitPagerNext'],
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {}

  public function submitSearch(array &$form, FormStateInterface $form_state): void
  {
    $form_state->set('page', 0);
    $form_state->setRebuild(TRUE);
  }

  public function submitPagerPrev(array &$form, FormStateInterface $form_state): void
  {
    $current = (int) ($form_state->get('page') ?? 0);
    $form_state->set('page', max(0, $current - 1));
    $form_state->setRebuild(TRUE);
  }

  public function submitPagerNext(array &$form, FormStateInterface $form_state): void
  {
    $current = (int) ($form_state->get('page') ?? 0);
    $form_state->set('page', $current + 1);
    $form_state->setRebuild(TRUE);
  }

  public function submitPagerNumber(array &$form, FormStateInterface $form_state): void
  {
    $trigger = $form_state->getTriggeringElement();
    $target = isset($trigger['#page_target']) ? (int) $trigger['#page_target'] : 0;
    $form_state->set('page', max(0, $target));
    $form_state->setRebuild(TRUE);
  }

  /**
   * Callback AJAX: reemplaza el contenedor de resultados.
   */
  public function ajaxRefresh(array &$form, FormStateInterface $form_state): AjaxResponse
  {
    $response = new AjaxResponse();
    $response->addCommand(new ReplaceCommand('#' . self::WRAPPER_ID, $form['results']));
    return $response;
  }
}
