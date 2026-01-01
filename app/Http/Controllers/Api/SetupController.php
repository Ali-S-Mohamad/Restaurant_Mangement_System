<?php

declare (strict_types = 1);

namespace App\Http\Controllers\Api;

use App\Http\Assemblers\SetupAssembler;
use App\Http\Controllers\Controller;
use App\Http\Requests\Setup\SetupTablesRequest;
use App\Http\Requests\Setup\UpdateProfileRequest;
use App\Services\SetupService;
use Exception;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\JsonResponse;

class SetupController extends Controller
{
    public function __construct(
        protected SetupService $service
    ) {}

    /**
     * Wizard Step 1: Update Restaurant Info (Logo, Color, etc.).
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        try {
            /** @var User $user */
            $user = $request->user();

            $restaurant = $user->restaurant;

            if (! $restaurant) {
                return self::error('User does not own a restaurant.', 403);
            }

            // 1. Assemble
            $dto = SetupAssembler::toProfileDTO($request);

            // 2. Service
            $updatedRestaurant = $this->service->updateProfile($restaurant, $dto);

            // 3. Response
            return self::success([
                'name'          => $updatedRestaurant->name,
                'logo_url'      => $updatedRestaurant->logo_path ? asset('storage/' . $updatedRestaurant->logo_path) : null,
                'primary_color' => $updatedRestaurant->primary_color,
            ], 'Restaurant profile updated successfully');

        } catch (Exception $e) {
            return self::error($e->getMessage(), 500);
        }
    }

    /**
     * Wizard Step 2: Create Branch and Generate Tables with QRs.
     */
    public function setupTables(SetupTablesRequest $request): JsonResponse
    {
        try {
            /** @var User $user */
            $user = $request->user();

            $restaurant = $user->restaurant;

            if (! $restaurant) {
                return self::error('User does not own a restaurant.', 403);
            }

            // 1. Assemble
            $dto = SetupAssembler::toTableBatchDTO($request);

            // 2. Service
            $result = $this->service->setupTables($restaurant, $dto);

            // 3. Response
            return self::success($result, 'Tables generated and QR codes created successfully', 201);

        } catch (Exception $e) {
            return self::error('Failed to generate tables: ' . $e->getMessage(), 500);
        }
    }
}
