<?php

namespace App\Http\Controllers\Website;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\ContactUsRepository;
use App\Http\Requests\ContactUsRequest;
use Illuminate\Http\JsonResponse;
use App\Traits\SystemTrait;
use Illuminate\View\View;
use DB;
use Mockery\Exception;

class ContactUsController extends BaseController
{
    use SystemTrait;
    public function __construct(ContactUsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function contactUs():View
    {
        return view('website.pages.contact_us');
    }

    public function store(ContactUsRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $dataInfo = $this->repository->create($data);
            if ($dataInfo)
            {
                $message = 'You sent your message successfully';
                $url = route('contactUs');
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::Rollback();
                $message = 'Failed to send message';
                return response()->json($this->successResponse($message, null, null), 200);

            }
        } catch (Exception $err) {
            DB::Rollback();
            $this->storeSystemError('Admin','ContactUsController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->back();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}
