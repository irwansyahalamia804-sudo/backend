<?php

namespace App\Http\Controllers;

use App\Models\RentalDetail;
use App\Http\Requests\StoreRentalDetailRequest;
use App\Http\Requests\UpdateRentalDetailRequest;
use Illuminate\Http\Request;

class RentalDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rentalDetails = RentalDetail::all();
        return response()->json([
            'status' => 'success',
            'data' => $rentalDetails
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(RentalDetail $rentalDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RentalDetail $rentalDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRentalDetailRequest $request, RentalDetail $rentalDetail)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RentalDetail $rentalDetail)
    {
        //
    }
}