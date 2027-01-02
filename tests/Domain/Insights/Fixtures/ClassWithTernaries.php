<?php

class ClassWithTernaries
{
    private const PUBLIC = true;

    public function first(array $values): string
    {
        return $values[0] ? 'yes' : 'no';
    }

    public function second(object $value): string
    {
        return $value instanceof static ? 'yes' : 'no';
    }

    public function third(): object
    {
        return new static ? $this : new self();
    }

    public function fourth(): string
    {
        return self::PUBLIC ? 'yes' : 'no';
    }
}
