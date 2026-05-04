<?php

namespace App\Http\Controllers\Admin;

use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Repositories\DashboardRepository;

class DashboardController extends Controller
{
    use SystemTrait;
    protected $repository;
    public function __construct(DashboardRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): View
    {
        $monthlyOrders = DB::table('orders')
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month')
            ->toArray();

        // 12 মাসের data full 0 সহ বানাই
        $orderCounts = [];
        for ($i = 1; $i <= 12; $i++) {
            $orderCounts[] = $monthlyOrders[$i] ?? 0;
        }

        return view('admins.dashboard.index', [
            'orderCounts' => $orderCounts
        ]);
    }

    function analytics(Request $req) {
      $ActiveCustomers = $this->dateFilter($this->repository->activeCustomers(), $req->start, $req->end);
        $InactiveCustomers = $this->dateFilter($this->repository->inactiveCustomers(), $req->start, $req->end);
        $orders = $this->dateFilter($this->repository->orders(), $req->start, $req->end);
        $shippingOrders = $this->dateFilter($this->repository->shippingOrders(), $req->start, $req->end);
        $OrderProcessing = $this->dateFilter($this->repository->orderProcessing(), $req->start, $req->end);
        $OrderCancelled = $this->dateFilter($this->repository->orderCancelled(), $req->start, $req->end);
        $OrderDelivered = $this->dateFilter($this->repository->orderDelivered(), $req->start, $req->end);
        $commissions = $this->dateFilter($this->repository->commissions(), $req->start, $req->end);
        $Products = $this->dateFilter($this->repository->products(), $req->start, $req->end);
        $orderPrice = $this->dateFilter($this->repository->orderPrice(), $req->start, $req->end);

        $data = [

            'ActiveCustomers'   => $ActiveCustomers->count(),
            'InactiveCustomers' => $InactiveCustomers->count(),
            'orders'            => $orders->count(),
            'shippingOrders'    => $shippingOrders->count(),
            'OrderProcessing'   => $OrderProcessing->count(),
            'OrderCancelled'    => $OrderCancelled->count(),
            'OrderDelivered'    => $OrderDelivered->count(),
            'commissions'       => $commissions->sum('commission'),
            'Products'          => $Products->count(),
            'orderPrice'        => $orderPrice->sum('product_price'),
        ];

        // dd($data);
        return view('admins.dashboard.__dashboard_analytics', $data);

    }

    private function dateFilter( $query, $start = null, $end = null){
        if (isset($start)) {
            $query->where('created_at', '>=', $start . ' 00:00:00');
        }

        if (isset($end)) {
            $query->where('created_at', '<=', $end . ' 23:59:59');
        }
        return $query;
    }

    public function imgUpload(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ],
        [
            'upload.required' => "An image file is required to process this request.",
            'upload.image' => "uploaded file must be a valid image format.",
            'upload.mimes' => "Supported Image Format are jpeg,png,gif,svg",
            'upload.max' => "Image file can't be more than 2 MB.",
        ]);


        if($request->hasFile('upload')) {

            $url=$this->imageUpload($request->file('upload'), 'images');
            $url=env('APP_URL').'/public/storage/'.$url;
            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $msg = 'Image successfully uploaded';
            // $response = "<script>window.parent.CKEDITOR.tools.callFunction('', '$url', '$msg')</script>";
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

            @header('Content-type: text/html; charset=utf-8');

            echo $response;

            // return response()->json($url);
        }
    }
}
