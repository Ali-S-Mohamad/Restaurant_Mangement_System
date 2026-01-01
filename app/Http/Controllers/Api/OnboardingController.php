<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Auth\OnboardingService;
use App\Http\Assemblers\TenantRequestAssembler;
use App\Http\Requests\Auth\RegisterTenantRequest;

/**
 * Class OnboardingController
 *
 * Entry point for tenant registration. Keeps the controller "thin" by delegating
 * validation to FormRequests (implied), transformation to Assemblers, and logic to Services.
 */
class OnboardingController extends Controller
{
    public function __construct(
        protected OnboardingService $service
    ) {}

    /**
     * Register a new restaurant owner.
     *
     * @param RegisterTenantRequest $request
     * @return JsonResponse
     */
    public function register(RegisterTenantRequest $request): JsonResponse
    {
        try {
            // 1. Assemble Request -> DTO
            $createDto = TenantRequestAssembler::toCreateDTO($request);

            // 2. Execute Service Logic
            $responseDto = $this->service->register($createDto);

            // 3. Return Standardized Success Response
            return self::success($responseDto->toArray(), 'Restaurant registered successfully', 201);

        } catch (Exception $e) {
            // 4. Return Standardized Error Response
            // In production, mask the actual exception message for security
            return self::error('Registration failed: ' . $e->getMessage(), 500);
        }
    }
}
