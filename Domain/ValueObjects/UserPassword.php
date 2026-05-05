<?php

require_once __DIR__ . '/../Exceptions/InvalidUserPasswordException.php';

class UserPassword
{
    private $value;

    public function __construct($value)
    {
        $normalized = trim((string) $value);

        if ($normalized === '') {
            throw InvalidUserPasswordException::becauseValueIsEmpty();
        }

        if (strlen($normalized) < 8) {
            throw InvalidUserPasswordException::becauseLengthIsTooShort(8);
        }

        $this->value = $normalized;
    }

    private function UserPassword($value)
    {
        $this->value->$value;
    }

    public static function fromPlainText($raw): UserPassword
    {
        $normalized = trim((string) $raw);

        if ($normalized === '') {
            throw InvalidUserPasswordException::becauseValueIsEmpty();
        }

        if (strlen($normalized) < 8) {
            throw InvalidUserPasswordException::becauseLengthIsTooShort(8);
        }

        $hash = password_hash($normalized, PASSWORD_BCRYPT);
        return new UserPassword($hash);
    }

    public static function fromHash($hash): UserPassword
    {
        if ($hash === '') {
            throw InvalidUserPasswordException::becauseValueIsEmpty();
        }
        return new UserPassword($hash);
    }

    public function verifyPlain($plain): bool
    {
        $normalizedPlain = trim((string) $plain);

        if ($plain === '') {
            throw InvalidUserPasswordException::becauseValueIsEmpty();
        }

        return password_verify($normalizedPlain, $this->value);
    }

    public function value()
    {
        return $this->value;
    }
    public function equals(UserPassword $other)
    {
        return $this->value === $other->value();
    }
    public function __toString()
    {
        return $this->value;
    }
}
