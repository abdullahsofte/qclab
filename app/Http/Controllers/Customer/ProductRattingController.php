<?php

namespace App\Http\Controllers\Customer;

use App\Http\Requests\ProductRatingRequest;
use App\Repositories\ProductRatingRepository;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Support\Facades\DB;

class ProductRattingController extends BaseController
{
    use SystemTrait;

    protected $ProductRatingRepository;

    public function __construct(ProductRatingRepository $ProductRatingRepository)
    {
        $this->ProductRatingRepository = $ProductRatingRepository;
    }

    public function store(ProductRatingRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();

            $data['customer_id'] = auth('customer')->user()->id ?? null;

            $dataInfo = $this->ProductRatingRepository->create($data);

            if ($dataInfo) {
                $message = 'Product Ratting Save Successfully';
                $this->storeCustomerWorkLog($dataInfo->id, 'brands', $message);
                $url = url()->previous();
                DB::commit();
                // return response()->json($this->successResponse($message, $url, $data), 200);
                return redirect()->back()->with('success', $message);
            } else {
                DB::rollBack();

                $message = "Failed To Create Brand.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin', 'ReviewController', 'store', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
