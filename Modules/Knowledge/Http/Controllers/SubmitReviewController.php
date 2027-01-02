<?php

namespace Modules\Knowledge\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Knowledge\Services\SubmitReviewService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class SubmitReviewController
{
    public function __construct(private SubmitReviewService $reviews) {}

    public function index(Request $request): View
    {
        return view('knowledge::reviews.index', ['reviews' => $this->reviews->pending($request->user())]);
    }

    public function store(Request $request, int $article): Response
    {
        $data = $request->validate([
            'version' => 'required|integer|min:1',
            'idempotency_key' => 'required|uuid',
        ]);

        try {
            $this->reviews->submit($request->user(), $article, (int) $data['version'], $data['idempotency_key']);
        } catch (ConflictHttpException $e) {
            return response($e->getMessage(), 409, ['Content-Type' => 'text/plain; charset=UTF-8']);
        }

        return redirect()->route('modules.knowledge.reviews.index')->with('status', 'Đã gửi duyệt.');
    }
}
