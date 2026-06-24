<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\POSMRequest;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    /**
     * Display vendor dashboard with production inbox
     */
    public function index(Request $request)
    {
        $vendorId = Auth::id();
        
        // Handle JSON requests for AJAX pagination
        if ($request->wantsJson()) {
            $productionTasks = POSMRequest::with(['user', 'approver'])
                ->where('assigned_vendor_id', $vendorId)
                ->where('status', 'approved')
                ->orderBy('deadline', 'asc')
                ->paginate(10);
                
            return response()->json([
                'success' => true,
                'data' => $productionTasks
            ]);
        }
        
        // Get production tasks assigned to this vendor
        $productionTasks = POSMRequest::with(['user', 'approver'])
            ->where('assigned_vendor_id', $vendorId)
            ->where('status', 'approved')
            ->orderBy('deadline', 'asc')
            ->paginate(10);
        
        // Calculate statistics
        $allTasks = POSMRequest::where('assigned_vendor_id', $vendorId)
            ->where('status', 'approved')
            ->get();
        
        $stats = [
            'total_tasks' => $allTasks->count(),
            'urgent_tasks' => $allTasks->filter(function($task) {
                if (!$task->deadline) return false;
                $deadline = \Carbon\Carbon::parse($task->deadline);
                $today = \Carbon\Carbon::now();
                $daysLeft = $today->diffInDays($deadline, false);
                return $daysLeft <= 3 && $daysLeft >= 0;
            })->count(),
            'on_process' => $allTasks->where('production_status', 'start_produce')->count(),
            'completed' => $allTasks->where('production_status', 'completed')->count(),
        ];

        return view('vendor-dashboard', compact('productionTasks', 'stats'));
    }

    /**
     * Get POSM request details for vendor
     */
    public function show($id)
    {
        $vendorId = Auth::id();
        
        $request = POSMRequest::with(['user', 'approver'])
            ->where('assigned_vendor_id', $vendorId)
            ->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $request
        ]);
    }

    /**
     * Get matpro receipts data for vendor dashboard (uploaded by Markom Branch)
     */
    public function getMatproReceipts(Request $request)
    {
        try {
            $receipts = \App\Models\MatproReceipt::with('user')
                ->orderBy('tanggal_diterima', 'desc')
                ->paginate(10);
            
            return response()->json([
                'success' => true,
                'data' => $receipts
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data penerimaan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get matpro receipt detail
     */
    public function getMatproReceiptDetail($id)
    {
        try {
            $receipt = \App\Models\MatproReceipt::with('user')->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $receipt
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat detail penerimaan: ' . $e->getMessage()
            ], 404);
        }
    }
}
