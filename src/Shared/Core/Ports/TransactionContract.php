<?php

namespace Marketplace\Shared\Core\Ports;

interface TransactionContract
{
    public function begin(): void;

    public function commit(): void;

    public function rollback(): void;

    /**
     * Выполняет callback внутри транзакции, откатывая её при исключении.
     *
     * @template T
     *
     * @param callable(): T $callback
     *
     * @return T
     */
    public function transactional(callable $callback): mixed;
}
