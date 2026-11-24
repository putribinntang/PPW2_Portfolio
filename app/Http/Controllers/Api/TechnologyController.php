<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\TechnologyResource;
use App\Models\Technology;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::withCount('projects')
            ->orderBy('name')
            ->get();

        return TechnologyResource::collection($technologies);
    }
}