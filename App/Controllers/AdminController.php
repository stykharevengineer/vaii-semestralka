<?php

namespace App\Controllers;

use App\Core\AppController;
use App\Models\Record;
use App\Models\Review;
use App\Models\User;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AdminController extends AppController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->requireLogin($request)) {
            return false;
        }
        return match ($action) {
            'index' => $this->isAdmin(),
            default => false,
        };
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'users' => User::getAll(orderBy: '`login` asc'),
            'recordCount' => Record::getCount(),
            'reviewCount' => Review::getCount(),
        ]);
    }
}
