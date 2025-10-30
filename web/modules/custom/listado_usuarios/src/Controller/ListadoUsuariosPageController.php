<?php

namespace Drupal\listado_usuarios\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\listado_usuarios\Form\ListadoUsuariosSearchForm;


class ListadoUsuariosPageController extends ControllerBase
{

  public function page()
  {
    $build['form'] = $this->formBuilder()->getForm(ListadoUsuariosSearchForm::class);
    return $build;
  }
}
