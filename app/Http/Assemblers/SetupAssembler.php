<?php

declare (strict_types = 1);

namespace App\Http\Assemblers;

use App\DTOs\Setup\RestaurantProfileDTO;
use App\DTOs\Setup\TableBatchCreateDTO;
use App\Http\Requests\Setup\SetupTablesRequest;
use App\Http\Requests\Setup\UpdateProfileRequest;

final class SetupAssembler
{
    public static function toProfileDTO(UpdateProfileRequest $request): RestaurantProfileDTO
    {
        return RestaurantProfileDTO::fromValidatedData($request->validated());
    }

    public static function toTableBatchDTO(SetupTablesRequest $request): TableBatchCreateDTO
    {
        return TableBatchCreateDTO::fromValidatedData($request->validated());
    }
}
