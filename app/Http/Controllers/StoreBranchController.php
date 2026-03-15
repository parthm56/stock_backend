<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StoreBranch;


class StoreBranchController extends Controller
{
    public function index()
    {
        return response()->json(StoreBranch::all());
    }

}
