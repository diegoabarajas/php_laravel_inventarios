<?php

namespace App\Infrastructure\Exceptions;

/**
 * Excepción para mapear errores del dominio a HTTP 422.
 *
 * Aquí la usamos como wrapper (no es parte del dominio).
 */
final class DomainValidationException extends \RuntimeException {}


