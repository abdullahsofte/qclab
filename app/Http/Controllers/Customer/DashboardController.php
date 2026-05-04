<?php

namespace App\Http\Controllers\Customer;

use App\Http\Requests\CustomerAddressRequest;
use App\Http\Requests\PasswordChangeRequest;
use App\Models\CustomerAddress;
use App\Models\WhiteList;
use App\Repositories\CustomerAddressRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\OrderRepository;
use App\Services\CartService;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PDF;


class DashboardController extends BaseController
{
    use SystemTrait;

    protected $orderRepository, $customerAddressModel, $cartService, $repository, $customerAddressRepository;

    public function __construct(
        OrderRepository $orderRepository,
        CustomerAddress $customerAddressModel,
        CustomerRepository $repository,
        CartService $cartService,
        CustomerAddressRepository $customerAddressRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->customerAddressModel = $customerAddressModel;
        $this->cartService = $cartService;
        $this->repository = $repository;
        $this->customerAddressRepository = $customerAddressRepository;
    }
    function dashboard(): View
    {
        $totalOrders = $this->orderRepository->getCustomerTotalOrders();
        $totalFavoriteProducts = $this->getTotalFavoriteProducts();
        return view('customers.dashboard', compact('totalOrders', 'totalFavoriteProducts'));
    }

    function customerOrderList(): View
    {
        $query = $this->orderRepository->orderListForCustomer();

        if (request()->filled('order_no'))
            $query->where('order_no', request()->order_no);

        if (request()->filled('start_date') && request()->filled('end_date'))
            $query->whereBetween(DB::raw("date('order_date')"), [request()->start_date, request()->end_date]);
        elseif (request()->filled("start_date"))
            $query->where('order_date', request()->start_date);
        elseif (request()->filled("end_date"))
            $query->where('order_date', request()->end_date);

        $orderList = $query->orderBy('id', 'desc')->paginate(10);

        return view('customers.orders', compact('orderList'));
    }

     function customerWishlist(): View
    {
        $query = $this->orderRepository->wishlistForCustomer();

        if (request()->filled('product_id'))
            $query->where('product_id', request()->product_id);

        $wishlist = $query->orderBy('id', 'desc')->paginate(10);

        return view('customers.wishlist', compact('wishlist'));
    }


    public function profileDetails(): View
    {
        // dd('Profile');
        $dataInfo = auth('customer')->user() ?? null;
        if (empty($dataInfo))
            abort(404);

        return view('customers.profile', compact('dataInfo'));
    }


    public function changePassword(): View
    {
        // dd('Profile');
        $dataInfo = auth('customer')->user() ?? null;
        if (empty($dataInfo))
            abort(404);

        return view('customers.changePassword', compact('dataInfo'));
    }
    public function changePasswordUpdate(PasswordChangeRequest $request)
    {
        try {
            $user = auth('customer')->user();

            if (!Hash::check($request->current_password, $user->password)) {

                return response()->json($this->warningResponse('Current Password Is Incorrect.', null, null), 200);
            }

            $user->update(['password' =>$request->password]);

            $message = $user->name . ' successfully updated your password';

            $url = url()->previous();

            return response()->json($this->successResponse($message, $url, null), 200);

        } catch (Exception $err) {

            $this->storeSystemError('Customer', 'DashboardController', 'store', substr($err->getMessage(), 0, 1000));

            $message = "Server Errors Occurred. Please Try Again.";

            $url = null;

            return response()->json($this->errorResponse($message, $url, null), $err->status??200);
        }
    }



    public function updateProfile(Request $request)
    {
        $id = auth('customer')->user()->id;

        $data = $request->validate([
            'name' => 'required|string',
            'email' => [
                'required',
                'email',
                Rule::unique('customers')->ignore($id),
            ],
            'phone' => [
                'nullable',
                'numeric',
                Rule::unique('customers')->ignore($id),
            ],
            'password' => 'nullable|string',
            'social_id' => 'nullable|string',
            'dob' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'customer_id' => 'nullable',
            'mobile' => 'nullable|array',
            'address' => 'nullable|array',
            'address_type' => 'nullable|array',
            'address_id' => 'nullable|array',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->imageUpload($request->file('photo'), 'profile/admin');
        }

        DB::beginTransaction();

        try {
            $dataInfo = $this->repository->update($data, $id);

            foreach ($data['address'] as $key => $value) {
                $addressData = [
                    'customer_id' => $id,
                    'address_type' => $request->address_type[$key],
                    'phone' => $request->mobile[$key],
                    'address' => $request->address[$key],
                ];

                if (!empty($request->address_id[$key])) {
                    $this->customerAddressRepository->update($addressData, $request->address_id[$key]);
                } else {
                    $this->customerAddressRepository->create($addressData);
                }
            }

            $message = auth('customer')->user()->first_name . ' successfully updated your profile info';
            // $this->storeAdminWorkLog($dataInfo->id, 'profile update', $message);

            DB::commit();

            $url = url()->previous();
            return response()->json($this->successResponse($message, $url, null), 200);
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin', 'DashboardController', 'store', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function storeNewAddress(CustomerAddressRequest $request)
    {
        DB::beginTransaction();

        try {

            $data = $request->validated();

            $data['customer_id'] = auth('customer')->user()->id ?? null;

            $dataInfo = $this->customerAddressModel->create($data);

            if ($dataInfo) {
                $message = 'New Address Save Successfully';
                $this->storeCustomerWorkLog($dataInfo->id, 'brands', $message);
                $url = null;
                DB::commit();
                $data = $this->customerAddressModel
                    ->leftJoin('view_delivery_areas', 'customer_addresses.union_id', '=', 'view_delivery_areas.union_id')
                    ->find($dataInfo->id);

                return response()->json($this->successResponse($message, $url, $data), 200);
            } else {
                DB::rollBack();

                $message = "Failed To Create Brand.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin', 'AdminController', 'store', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    private function getTotalFavoriteProducts()
    {
        $query = WhiteList::query();

        if (auth('customer')->check()) {
            $query->where(function ($q) {
                $q->where('customer_ip', request()->ip())
                    ->orWhere('customer_id', auth('customer')->user()->id);
            });
        } else {
            $query->where('customer_ip', request()->ip());
        }

        return  $query->count();
    }

    public function invoicePrint($order_no)
    {
        try {
            $orderInfo = $this->cartService->getOrderInfoForCustomer(request()->order_no);
            if (!$orderInfo) {
                return abort(404, 'Order not found!');
            }

            $fileName = 'invoice-' . ($orderInfo->order_no ?? uniqid()) . '.pdf';
            $data = [
                'orderInfo' => $orderInfo,
                'fileName' => $fileName,
            ];


            // \Log::info('Generating PDF for order_no: ' . $order_no);
            // return view('customers.invoice', $data);

            $pdf = PDF::loadView('customers.invoice', $data);
            return $pdf->stream($fileName);

        } catch (\Exception $e) {
            // \Log::error('Error generating invoice PDF: ' . $e->getMessage());
            return abort(404, 'Unable to generate the invoice.');
        }
    }

    public function challanPrint($order_no)
    {
        try {
            $orderInfo = $this->cartService->getOrderInfoForCustomer(request()->order_no);

            if (!$orderInfo) {
                return abort(404, 'Order not found!');
            }
            // return view('customers.challan',compact('orderInfo'));

            $fileName = 'challan-' . ($orderInfo->order_no ?? uniqid()) . '.pdf';
            $data = [
                'orderInfo' => $orderInfo,
                'fileName' => $fileName,
            ];

            // Log to debug
            // \Log::info('Generating PDF for order_no: ' . $order_no);

            $pdf = PDF::loadView('customers.challan', $data);
            return $pdf->stream($fileName);

        } catch (\Exception $e) {
            // \Log::error('Error generating invoice PDF: ' . $e->getMessage());
            return abort(404, 'Unable to generate the invoice.');
        }
    }


    // public function invoicePrint($order_no)
    // {
    //     try {
    //         $orderInfo = $this->cartService->getOrderInfoForCustomer(request()->order_no);
    //         // return view('customers.invoice',compact('orderInfo'));
    //         if (!$orderInfo) {
    //             return abort(404, 'Order not found!');
    //         }
    //         $fileName = 'invoice-' . ($orderInfo->order_no ?? uniqid()) . '.pdf';
    //         $data = [
    //             'orderInfo' => $orderInfo,
    //             'fileName' => $fileName,
    //         ];

    //         $pdf = PDF::loadView('customers.invoice', $data);
    //         return $pdf->stream($fileName);

    //     } catch (\Exception $e) {
    //         return abort(404, 'Unable to generate the invoice.', $e->getMessage());
    //     }
    // }


}
