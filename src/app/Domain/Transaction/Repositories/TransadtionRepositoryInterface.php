<?php

namespace App\Domain\Transaction\Repositories;

use App\Domain\Transaction\Models\Transaction;
use Illuminate\Pagination\LengthAwarePaginator;

interface TransadtionRepositoryInterface
{
    public function findById(int $id): ?Transaction;
    public function findByUser(int $userId): LengthAwarePaginator;
    public function save(Transaction $transaction): Transaction;
    public function delete(int $id): bool;
}