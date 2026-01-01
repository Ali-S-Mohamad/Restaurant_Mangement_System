<?php

declare(strict_types=1);

namespace App\DTOs\Setup;

use Illuminate\Contracts\Support\Arrayable;

/**
 * Class TableBatchCreateDTO
 * Carries data for creating a branch and generating tables/QRs (Step 2 of Wizard).
 */
final readonly class TableBatchCreateDTO implements Arrayable
{
    /**
     * @param string $branchName e.g., "Main Branch"
     * @param array<string> $tableNames List of table names e.g., ["Table 1", "Table 2", "VIP"]
     */
    public function __construct(
        public string $branchName,
        public array $tableNames
    ) {}

    public static function fromValidatedData(array $data): self
    {
        return new self(
            branchName: $data['branch_name'],
            tableNames: $data['tables'] // Expecting array of strings
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
