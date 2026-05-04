<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\AboutUsRepository;
use App\Http\Requests\AboutUsRequest;
use Illuminate\Http\JsonResponse;
use App\Traits\SystemTrait;
use Illuminate\View\View;
use DB;

class AboutUsController extends BaseController
{

    use SystemTrait;

    protected $repository;

    public function __construct(AboutUsRepository $repository)
    {
        $this->repository = $repository;
    }
    function index() : View {

        $dataInfo = $this->repository->findOne();

        return view('admins.aboutUs.index',compact('dataInfo'));
    }
    public function store(AboutUsRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $dataInfo=$this->repository->createOrUpdate($data);

            if ($dataInfo) {
                $message = 'About Us '.(($dataInfo->wasChanged())?'Updated':'Created').' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'about_us',$message);
                $url = (auth('admin')->user()->can('About-us')) ? route('admin.aboutUs.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);

            } else {
                DB::rollBack();
                $message = "Failed To Create About Us.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','AboutUsController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->back();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }

    }

}
