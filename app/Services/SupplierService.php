<?php

namespace App\Services;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class SupplierService
{
    public function __construct(
        private readonly SupplierRepositoryInterface $suppliers,
        private readonly ActivityLogService $activityLog,
    ) {}

    public function create(array $data, int $userId): Supplier
    {
        return DB::transaction(function () use ($data, $userId) {
            $supplier = $this->suppliers->create($data);

            $this->activityLog->log(
                $userId,
                'supplier.created',
                "Supplier {$supplier->supplier_name} ditambahkan."
            );

            return $supplier;
        });
    }

    public function update(Supplier $supplier, array $data, int $userId): Supplier
    {
        return DB::transaction(function () use ($supplier, $data, $userId) {
            $updated = $this->suppliers->update($supplier, $data);

            $this->activityLog->log(
                $userId,
                'supplier.updated',
                "Supplier {$updated->supplier_name} diperbarui."
            );

            return $updated;
        });
    }

    public function delete(Supplier $supplier, int $userId): void
    {
        DB::transaction(function () use ($supplier, $userId) {
            $name = $supplier->supplier_name;
            $this->suppliers->delete($supplier);

            $this->activityLog->log(
                $userId,
                'supplier.deleted',
                "Supplier {$name} dihapus."
            );
        });
    }
}
