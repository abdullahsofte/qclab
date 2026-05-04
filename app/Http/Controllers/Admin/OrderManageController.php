<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\OrderStatusLogRequest;
use App\Http\Requests\OrderStatusRequest;
use App\Models\Order;
use App\Repositories\OrderRepository;
use App\Repositories\OrderStatusLogRepository;
use App\Repositories\OrderStatusRepository;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class OrderManageController extends BaseController
{
    use SystemTrait;

    protected $orderRepository, $orderStatusLogRepository, $productRepository, $customerRepository, $orderStatusRepository;

    public function __construct(
        OrderRepository $orderRepository,
        OrderStatusRepository $orderStatusRepository,
        OrderStatusLogRepository $orderStatusLogRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->orderStatusRepository = $orderStatusRepository;
        $this->orderStatusLogRepository = $orderStatusLogRepository;
    }
    function index(): View
    {
        $query = $this->orderRepository->list()
            ->with(['customerInfo', 'deliveryAddress', 'lastStatus'])
            ->orderBy('id','desc');

        if (request()->filled('order_id')) {
            $query->where(function ($q) {
                $q->where('id', request()->order_id)
                    ->orWhere('order_no', request()->order_id);
            });
        }
        if (request()->filled('start_date') && request()->filled('end_date')) {
            $query->whereBetween(DB::raw("date(order_date)"), [request()->start_date, request()->end_date]);
        } elseif (request()->filled('start_date')) {
            $query->where(DB::raw("date(order_date)"), request()->start_date);
        } elseif (request()->filled('end_date')) {
            $query->where(DB::raw("date(order_date)"), '<=', request()->end_date);
        } else {
            $query->where(DB::raw("year(order_date)"), date("Y"))
                ->where(DB::raw("month(order_date)"), date("m"));
        }

        $orderList = $query->paginate(20);

        $orderStatusList = $this->orderStatusRepository->list()->get();

        return view('admins.order.index', compact('orderList', 'orderStatusList'));
    }

    public function orderStatusUpdate(Request $request)
    {
        DB::beginTransaction();
        try {
            $dataInfo = $this->orderStatusRepository->find(request()->status);

            $statusLog['order_id'] = $request->order_id;
            $statusLog['order_status_id'] = $dataInfo->id;
            $statusLog['note'] = $request->note;
            $statusLog['track_url'] = $request->track_url;

            if (isset($dataInfo)) {
                $data['office_label'] = $dataInfo->office_label == 'Yes' ? 1 : 0;
                $data['is_paid'] = $dataInfo->is_paid == 'Yes' ? 1 : 0;
                $data['is_cash_on'] = $dataInfo->is_cash_on == 'Yes' ? 1 : 0;
                $data['is_cancel'] = $dataInfo->is_cancel == 'Yes' ? 1 : 0;
                $data['is_delivered'] = $dataInfo->is_delivered == 'Yes' ? 1 : 0;
                $data['is_processing'] = $dataInfo->is_processing == 'Yes' ? 1 : 0;
                $data['is_shipping'] = $dataInfo->is_shipping == 'Yes' ? 1 : 0;
                $data['show_for_seller'] = $dataInfo->show_for_seller == 'Yes' ? 1 : 0;
            }
            $dataInfo = $this->orderRepository->update($data, $request->order_id);
            $this->orderStatusLog->create($statusLog);

            if ($dataInfo) {
                $message = 'Order Status update Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'Order update', $message);
                DB::commit();
                return response()->json($this->successResponse($message, null, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create orderStatus.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'OrderManageController', 'orderStatusUpdate', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
    public function printInvoice()
    {
        try {
            $orderInfo = $this->orderRepository->invoice(request()->order_no);

            if (!empty($orderInfo)) {
                $fileName = 'invoice-' . ($orderInfo->order_no ?? uniqid()) . '.pdf';

                $data = [
                    'orderInfo' => $orderInfo,
                    'fileName' => $fileName,
                ];
                // return view('admins.order.invoice', $data);
                $pdf = PDF::loadView('admins.order.invoice', $data);
                return $pdf->stream($fileName);
            } else {
                return abort(404);
            }
        } catch (Exception $err) {
            dd($err);
            abort(404);
        }
    }
    public function orderStatusLogs()
    {
        try {
            $orderInfo = $this->orderRepository->orderStatusLogs(request()->order_id);
            $statusList = $this->orderStatusRepository->activeList();

            return view('admins.order.order_status_logs', compact('orderInfo', 'statusList'));
        } catch (Exception $err) {
            // dd($err);
            abort(404);
        }
    }

    public function changeStatus(OrderStatusLogRequest $request)
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();

            $dataInfo = $this->orderStatusLogRepository->create($data);

            $statusInfo = $this->orderStatusRepository->find($request->order_status_id);

            if ($dataInfo && $this->changeOrderStatus($dataInfo, $statusInfo)) {
                $message = 'Order Status Changed Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'order_status_logs', $message);
                // $url = null;
                $url = route('admin.order.index');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create FooterMenu.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'OrderManageController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    private function changeOrderStatus($statusLogInfo, $statusInfo)
    {
        $orderInfo = $this->orderRepository->find($statusLogInfo->order_id);

        if (!empty($orderInfo)) {

            $orderInfo->is_bkash_paid = ($statusInfo->is_bkash_paid=='Yes');

            $orderInfo->is_online_paid =($statusInfo->is_online_paid=='Yes');

            $orderInfo->is_cash_on = ($statusInfo->is_cash_on=='Yes');

            $orderInfo->is_address_printed = ($statusInfo->is_address_printed=='Yes');

            $orderInfo->is_invoice_printed = ($statusInfo->is_invoice_printed=='Yes');

            $orderInfo->is_delivered = ($statusInfo->is_delivered=='Yes');

            $orderInfo->is_cancelled = ($statusInfo->is_cancelled=='Yes');

            $orderInfo->is_proccessing = ($statusInfo->is_proccessing=='Yes');

            $orderInfo->is_packing = ($statusInfo->is_packing=='Yes');

            $orderInfo->is_shipping = ($statusInfo->is_shipping=='Yes');

            if($orderInfo->save()){
                $message = 'Order Status Changed';
                $this->storeAdminWorkLog($orderInfo->id, 'orders', $message);

                return true;
            }
            else{
                return false;
            }

        } else {
            return false;
        }
    }
}
