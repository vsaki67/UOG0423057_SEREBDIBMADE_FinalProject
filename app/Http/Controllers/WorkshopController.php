<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Workshop;
use Carbon\Carbon;

class WorkshopController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'duration' => 'nullable|integer|min:1|max:480',
            'capacity' => 'nullable|integer|min:1|max:1000',
            'description' => 'nullable|string|max:1000',
            'price' => 'nullable|numeric|min:0'
        ]);

        try {
            $workshop = Workshop::create([
                'title' => $request->title,
                'description' => $request->description,
                'date' => Carbon::parse($request->date),
                'end_date' => Carbon::parse($request->date)->addMinutes($request->duration ?? 60),
                'capacity' => $request->capacity ?? 20,
                'price' => $request->price ?? 0,
                'status' => 'upcoming'
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Workshop scheduled successfully',
                    'workshop' => $workshop
                ]);
            }

            return redirect()->route('admin.sales.analytics')
                           ->with('success', 'Workshop scheduled successfully');

        } catch (\Exception $e) {
            \Log::error('Workshop creation failed:', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to schedule workshop'
                ], 500);
            }

            return back()->withErrors(['error' => 'Failed to schedule workshop'])
                         ->withInput();
        }
    }
}