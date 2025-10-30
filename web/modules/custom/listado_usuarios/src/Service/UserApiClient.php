<?php

namespace Drupal\listado_usuarios\Service;

use JsonException;
use RuntimeException;

/**
 * Simula una llamada POST a un API que devuelve usuarios en JSON.
 * Filtra y pagina en memoria.
 */
class UserApiClient
{

  /**
   * @param array $payload
   *   ['name' => '', 'surname' => '', 'email' => '', 'page' => 0, 'per_page' => 5]
   */
  public function fetchUsers(array $payload): array
  {
    try {
      $json = $this->simulatePostRequest($payload);
      $decoded = json_decode($json, TRUE, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
      throw new RuntimeException('No se pudo decodificar la respuesta del API simulado.', 0, $exception);
    }

    if (!is_array($decoded)) {
      throw new RuntimeException('La respuesta del API simulado no es válida.');
    }

    $decoded['usuarios'] = isset($decoded['usuarios']) && is_array($decoded['usuarios']) ? $decoded['usuarios'] : [];
    $decoded['total'] = (int) ($decoded['total'] ?? count($decoded['usuarios']));
    $decoded['page'] = (int) ($decoded['page'] ?? 0);
    $decoded['per_page'] = (int) ($decoded['per_page'] ?? 5);

    return $decoded;
  }

  /**
   * Simula una llamada POST que serializa la respuesta a JSON.
   */
  private function simulatePostRequest(array $payload): string
  {
    try {
      return json_encode($this->filterUsers($payload), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    } catch (JsonException $exception) {
      throw new RuntimeException('No se pudo codificar la respuesta del API simulado.', 0, $exception);
    }
  }

  /**
   * Ejecuta filtrado y paginado en memoria emulando la respuesta del API.
   */
  private function filterUsers(array $payload): array
  {
    $all = $this->seedUsers();

    $name = trim((string) ($payload['name'] ?? ''));
    $surname = trim((string) ($payload['surname'] ?? ''));
    $email = trim((string) ($payload['email'] ?? ''));
    $page = max(0, (int) ($payload['page'] ?? 0));
    $perPage = max(1, (int) ($payload['per_page'] ?? 5));

    $filtered = array_values(array_filter($all, function ($u) use ($name, $surname, $email) {
      $ok = TRUE;
      if ($name !== '') {
        $username = (string) ($u['username'] ?? '');
        $displayName = (string) ($u['name'] ?? '');
        $ok = $ok && (
          stripos($displayName, $name) !== FALSE ||
          stripos($username, $name) !== FALSE
        );
      }
      if ($surname !== '') {
        $ok = $ok && (
          stripos($u['surname1'], $surname) !== FALSE ||
          stripos($u['surname2'], $surname) !== FALSE
        );
      }
      if ($email !== '') {
        $ok = $ok && stripos($u['email'], $email) !== FALSE;
      }
      return $ok;
    }));

    $total = count($filtered);
    $offset = $page * $perPage;
    $slice = array_slice($filtered, $offset, $perPage);

    return [
      'usuarios' => array_values($slice),
      'total' => $total,
      'page' => $page,
      'per_page' => $perPage,
    ];
  }

  /**
   * Genera usuarios de ejemplo suficientes para paginar (25).
   */
  private function seedUsers(): array
  {
    $users = [];
    $users[] = [
      'id' => 1,
      'username' => 'admin',
      'email' => 'admin@yopmail.com',
      'name' => 'admin',
      'surname1' => 'admin',
      'surname2' => 'admin',
    ];
    for ($i = 2; $i <= 25; $i++) {
      $users[] = [
        'id' => $i,
        'username' => "admin{$i}",
        'email' => "admin{$i}@yopmail.com",
        'name' => "admin{$i}",
        'surname1' => "admin{$i}",
        'surname2' => "admin{$i}",
      ];
    }
    return $users;
  }
}
