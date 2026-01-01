<?php

declare(strict_types=1);

namespace App\Http\Assemblers;

use Illuminate\Http\Request;
use App\DTOs\Onboarding\TenantCreateDTO;
use App\Http\Requests\Auth\RegisterTenantRequest;

/**
 * Class TenantRequestAssembler
 *
 * Responsible for converting HTTP requests into strongly-typed DTOs.
 */
final class TenantRequestAssembler
{
    /**
     * Transform request to CreateDTO.
     * Note: In a real scenario, type hint the specific FormRequest (e.g., RegisterRequest).
     *
     * @param Request $request
     * @return TenantCreateDTO
     */
    public static function toCreateDTO(RegisterTenantRequest $request): TenantCreateDTO
    {
        // Assuming validation happened in the FormRequest before calling this
        // or $request->validated() is available.
        $data = $request->validated();

        return TenantCreateDTO::fromValidatedData($data);
    }
}
