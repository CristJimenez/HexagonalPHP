<?php

declare(strict_types=1);

require_once __DIR__ . '/../Ports/In/GetUserByIdUseCase.php';
require_once __DIR__ . '/../Ports/Out/GetUserByIdPort.php';
require_once __DIR__ . '/Mappers/UserApplicationMapper.php';

require_once __DIR__ . '/../../Domain/Exceptions/UserNotFoundException.php';

final class GetUserByIdService implements GetUserByIdUseCase
{
    private GetUserByIdPort $getUserByIdPort;

    public function __construct(GetUserByIdPort $getUserByIdPort)
    {
        $this->getUserByIdPort = $getUserByIdPort;
    }

    public function execute(GetUserByIdQuery $query): UserModel
    {
        $UserId = UserApplicationMapper::fromGetUserByIdQueryToUserId(($query));
        $user = $this->getUserByIdPort->getById($UserId);

        if ($user == null) {
            throw UserNotFoundException::becauseIdWasNotFound($UserId->value());
        }

        return $user;
    }
}
