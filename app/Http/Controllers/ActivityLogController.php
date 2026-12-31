<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan daftar Activity Logs.
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')
            ->latest();

        // Filter berdasarkan pengguna
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan modul
        if ($request->filled('module')) {
            $moduleAliases = [
                'Permintaan Pembelian' => [
                    'Permintaan Pembelian',
                    'PermintaanPembelian',
                    'permintaan pembelian',
                    'permintaan-pembelian',
                ],
                'Purchase Order' => [
                    'Purchase Order',
                    'PurchaseOrder',
                    'purchase order',
                    'purchase-order',
                ],
                'Job Order' => [
                    'Job Order',
                    'JobOrder',
                    'JobOrderDocument',
                    'job-orders',
                ],
            ];

            $selectedModule = $request->module;

            if (isset($moduleAliases[$selectedModule])) {
                $query->whereIn('log_name', $moduleAliases[$selectedModule]);
            } else {
                $query->where('log_name', $selectedModule);
            }
        }

        // Filter berdasarkan aktivitas
        if ($request->filled('activity')) {
            $query->where('description', $request->activity);
        }

        // Filter tanggal awal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter tanggal akhir
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activityLogs = $query->paginate(15)->withQueryString();

        // Data untuk filter
        $users = User::orderBy('name')->get();

        $rawModules = ActivityLog::select('log_name')
            ->whereNotNull('log_name')
            ->distinct()
            ->orderBy('log_name')
            ->pluck('log_name');

        $modules = $rawModules
            ->map(function ($name) {
                return match ($name) {
                    'PermintaanPembelian',
                    'permintaan pembelian',
                    'permintaan-pembelian' => 'Permintaan Pembelian',

                    'PurchaseOrder',
                    'purchase order',
                    'purchase-order' => 'Purchase Order',

                    'JobOrder',
                    'JobOrderDocument',
                    'job-orders' => 'Job Order',

                    default => $name,
                };
            })
            ->unique()
            ->sort()
            ->values();

        $activities = ActivityLog::select('description')
            ->whereNotNull('description')
            ->distinct()
            ->orderBy('description')
            ->pluck('description');

        return view('activity-logs.index', compact(
            'activityLogs',
            'users',
            'modules',
            'activities'
        ));
    }

    /**
     * Menampilkan detail Activity Log.
     */
    public function show(ActivityLog $activityLog)
    {
        $activityLog->load('user');

        return view('activity-logs.show', compact('activityLog'));
    }
}