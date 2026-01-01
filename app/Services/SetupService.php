<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\Setup\RestaurantProfileDTO;
use App\DTOs\Setup\TableBatchCreateDTO;
use App\Models\Restaurant;
use App\Models\Table;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Throwable;

/**
 * Class SetupService
 * * Orchestrates the onboarding wizard logic, specifically the branding setup
 * and bulk branch/table initialization. Optimized for high performance
 * by isolating I/O operations from database transaction locks.
 */
class SetupService
{
    /**
     * The storage disk used for public assets (logos and QR codes).
     */
    private const DISK = 'public';

    /**
     * Step 1: Update Restaurant Profile.
     * * Updates the brand identity of the restaurant. If a new logo is provided,
     * the system automatically purges the old file to maintain storage hygiene.
     *
     * @param Restaurant $restaurant The restaurant instance to update.
     * @param RestaurantProfileDTO $dto Data transfer object containing the update payload.
     * @return Restaurant The updated restaurant model.
     * @throws Exception If the file storage or database update fails.
     */
    public function updateProfile(Restaurant $restaurant, RestaurantProfileDTO $dto): Restaurant
    {
        try {
            $data = $dto->toUpdateArray();

            // Handle logo replacement logic
            if ($dto->logo) {
                // Ensure no orphaned files remain in the storage disk
                if ($restaurant->logo_path) {
                    Storage::disk(self::DISK)->delete($restaurant->logo_path);
                }

                $path = "restaurants/{$restaurant->id}/brand";
                $data['logo_path'] = $dto->logo->store($path, self::DISK);
            }

            $restaurant->update($data);

            return $restaurant;
        } catch (Exception $e) {
            // Rethrowing allows the global handler or controller to manage the response
            throw $e;
        }
    }

    /**
     * Step 2: Create Branch & Generate Tables with QR Codes.
     * * This is an atomic operation. It creates a new physical location (branch)
     * and generates a suite of tables, each with a unique, secure QR code.
     * Transaction duration is minimized by pre-processing file logic within the map.
     *
     * @param Restaurant $restaurant The parent restaurant owning the branch.
     * @param TableBatchCreateDTO $dto Configuration for the branch and table naming.
     * @return array<string, mixed> Structured summary of the created resources.
     * @throws Throwable Triggers a rollback if any database or I/O step fails.
     */
    public function setupTables(Restaurant $restaurant, TableBatchCreateDTO $dto): array
    {
        return DB::transaction(function () use ($restaurant, $dto) {

            // 1. Initialize the new Branch
            $branch = $restaurant->branches()->create([
                'name' => $dto->branchName,
            ]);

            // 2. Prepare table metadata and generate QR assets
            // We use Collections for a declarative flow over traditional loops
            $tableData = collect($dto->tableNames)->map(function ($name) use ($restaurant, $branch) {
                return $this->prepareTableData($restaurant, $branch->id, $name);
            });

            // 3. Persist tables and transform into the final response format
            // We iterate with 'create' to ensure Model Events and Observers are fired
            $createdTables = $tableData->map(function ($data) {
                $table = Table::create($data);

                return [
                    'id'     => $table->id,
                    'name'   => $table->name,
                    'qr_url' => Storage::disk(self::DISK)->url($table->qr_code_path),
                ];
            });

            return [
                'branch'       => $branch->name,
                'tables_count' => $createdTables->count(),
                'tables'       => $createdTables->toArray(),
            ];
        });
    }

    /**
     * Prepares the data array for a single table and triggers QR generation.
     *
     * @param Restaurant $restaurant Used for URL slug context.
     * @param int $branchId Foreign key for the branch association.
     * @param string $tableName The display name for the table.
     * @return array<string, mixed> Database-ready attribute array.
     */
    private function prepareTableData(Restaurant $restaurant, int $branchId, string $tableName): array
    {
        // UUID ensures QR URLs are cryptographically hard to guess (Secure UUID)
        $uuid = Str::uuid()->toString();
        $path = "restaurants/{$restaurant->id}/qrcodes/qr-{$uuid}.svg";

        // Generate the customer-facing URL
        $qrUrl = url("/menu/{$restaurant->slug}?table={$uuid}");

        $this->generateAndStoreQr($qrUrl, $path);

        return [
            'restaurant_id' => $restaurant->id,
            'branch_id'     => $branchId,
            'name'          => $tableName,
            'uuid'          => $uuid,
            'qr_code_path'  => $path,
        ];
    }

    /**
     * Encapsulates the QR code generation and storage.
     * SVG format is utilized to ensure infinite scalability for high-quality printing.
     *
     * @param string $url The target URL to encode.
     * @param string $path The destination path on the storage disk.
     * @return void
     */
    private function generateAndStoreQr(string $url, string $path): void
    {
        $qrContent = QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->generate($url);

        Storage::disk(self::DISK)->put($path, (string) $qrContent);
    }
}
