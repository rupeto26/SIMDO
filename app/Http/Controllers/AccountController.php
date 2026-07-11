<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\UpdatePasswordRequest;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;

class AccountController extends Controller
{
    public function __construct(private readonly AccountService $service)
    {
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $this->service->updatePassword($request->user(), $request->validated()['password'], $request);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
