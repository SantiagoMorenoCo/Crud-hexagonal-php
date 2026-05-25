<?php

declare(strict_types=1);

final class GetUserByIdQuery
{
    public string $id;

    public function __construct(string $id)
    {
        $this->id = $id;
    }
}