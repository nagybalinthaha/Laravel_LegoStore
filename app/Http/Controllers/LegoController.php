<?php

namespace App\Http\Controllers;

use App\Models\Lego;
use App\Http\Requests\StoreLegoRequest;
use App\Http\Requests\UpdateLegoRequest;

class LegoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $legos = Lego::all()->sortBy('name', SORT_STRING | SORT_FLAG_CASE );
        return view('legos.index', compact('legos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLegoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Lego $lego)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lego $lego)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLegoRequest $request, Lego $lego)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lego $lego)
    {
        //
    }
}
