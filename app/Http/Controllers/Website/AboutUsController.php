<?php

namespace App\Http\Controllers\Website;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\AboutUsRepository;
use App\Repositories\ClientRepository;
use Illuminate\Http\JsonResponse;
use App\Traits\SystemTrait;
use Illuminate\View\View;

class AboutUsController extends BaseController
{
    use SystemTrait;
    protected $repository, $clientRepository;

    public function __construct(AboutUsRepository $repository, ClientRepository $clientRepository)
    {
        $this->repository = $repository;
        $this->clientRepository = $clientRepository;
    }

    public function aboutUs():View
    {
        $dataInfo = $this->repository->findOne();
         $clientList = $this->clientRepository->activeList();
        return view('website.pages.about_us', compact('dataInfo', 'clientList'));
    }
    public function privacyPolicy():View
    {
        $dataInfo = $this->repository->findOne();
        return view('website.pages.privacy_policy', compact('dataInfo'));
    }
}
