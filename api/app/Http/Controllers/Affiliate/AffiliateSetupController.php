<?php

namespace App\Http\Controllers\Affiliate;

use App\Http\Controllers\Controller;
use App\Models\AffiliateSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AffiliateSetupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Level configuration behind the affiliate dashboard.
     *
     * Returns every row of affiliate_setup ordered by level so the frontend
     * can render one card per level (name + trade profile commission) instead
     * of the previously hard coded 10 levels. `status` travels with the payload
     * and the dashboard only renders active rows.
     */
    public function getAffiliateSetup(Request $request)
    {
        $levels = AffiliateSetup::orderBy('level')
            ->get(['id', 'level', 'name', 'trade_profit_comission', 'status']);

        return response()->json([
            'levels' => $levels,
        ]);
    }

    /**
     * Admin list (Level / Trade Profit Comm. / Action) with search and paging.
     */
    public function affiliateSetupList(Request $request)
    {
        $page     = $request->input('page', 1);
        $pageSize = $request->input('pageSize', 10);
        $search   = $request->input('searchQuery');
        $filter   = $request->input('selectedFilter');

        $query = AffiliateSetup::orderBy('level');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('level', 'like', '%' . $search . '%');
            });
        }

        // "0,1" = all statuses, otherwise only active / inactive rows.
        if (!empty($filter) && $filter !== '0,1') {
            $query->where('status', $filter);
        }

        $paginator = $query->paginate($pageSize, ['*'], 'page', $page);

        $rows = $paginator->getCollection()->map(function ($item) {
            return [
                'id'                     => $item->id,
                'level'                  => $item->level,
                'name'                   => $item->name,
                'trade_profit_comission' => $item->trade_profit_comission,
                'status'                 => $item->status,
            ];
        });

        return response()->json([
            'data'           => $rows,
            'current_page'   => $paginator->currentPage(),
            'total_pages'    => $paginator->lastPage(),
            'total_records'  => $paginator->total(),
        ], 200);
    }

    /**
     * Single level row used by the edit screen.
     */
    public function affiliateSetupRow($id)
    {
        $row = AffiliateSetup::where('id', $id)->first();

        if (empty($row)) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        return response()->json([
            'data' => [
                'id'                     => $row->id,
                'level'                  => $row->level,
                'name'                   => $row->name,
                'trade_profit_comission' => $row->trade_profit_comission,
                'status'                 => $row->status,
            ],
        ], 200);
    }

    /**
     * Create (no id) or update (id present) a level row.
     */
    public function saveAffiliateSetup(Request $request)
    {
        $levelRule = 'required|integer|min:1|unique:affiliate_setup,level';

        if (!empty($request->id)) {
            // The level being edited may keep its own value.
            $levelRule = 'required|integer|min:1|unique:affiliate_setup,level,' . $request->id;
        }

        $validator = Validator::make($request->all(), [
            'level'                  => $levelRule,
            'name'                   => 'required|string|max:255',
            'trade_profit_comission' => 'required|numeric|min:0|max:999999.99',
            'status'                 => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = [
            'level'                  => $request->level,
            'name'                   => $request->name,
            'trade_profit_comission' => $request->trade_profit_comission,
            'status'                 => $request->status,
        ];

        if (empty($request->id)) {
            AffiliateSetup::create($data);
        } else {
            $row = AffiliateSetup::where('id', $request->id)->first();

            if (empty($row)) {
                return response()->json(['message' => 'Record not found'], 404);
            }

            $row->update($data);
        }

        return response()->json(['message' => 'success'], 200);
    }

    /**
     * Delete a level row.
     */
    public function deleteAffiliateSetup($id)
    {
        $row = AffiliateSetup::where('id', $id)->first();

        if (empty($row)) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        $row->delete();

        return response()->json(['message' => 'success'], 200);
    }
}
