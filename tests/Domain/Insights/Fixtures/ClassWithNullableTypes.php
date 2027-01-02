<?php

final class ClassWithNullableTypes
{
    private const ?string NAME = null;

    public ?int $id;

    protected static ?string $name = null;

    public private(set) ?string $email = null;

    public function __construct(private readonly ?int $age)
    {
    }

    public function closures(): array
    {
        return [
            function (?int $first, ?int $second): ?int {
                return $first;
            },
            static fn (?int $value): ?int => $value,
        ];
    }
}
