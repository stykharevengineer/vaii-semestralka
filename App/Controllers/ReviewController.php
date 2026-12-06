<?php

namespace App\Controllers;

use App\Core\AppController;
use App\Models\Record;
use App\Models\Review;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ReviewController extends AppController
{
    public function authorize(Request $request, string $action): bool
    {
        switch ($action) {
            case 'index':
                return true;
            case 'add':
                return $this->requireLogin($request);
            case 'edit':
            case 'save':
            case 'delete':
                if (!$this->requireLogin($request)) {
                    return false;
                }
                $id = (int)$request->value('id');
                if ($id === 0) {
                    return $action === 'save';
                }
                $review = Review::getOne($id);
                return $review === null || $this->canManage($review);
            default:
                return false;
        }
    }

    public function index(Request $request): Response
    {
        $recordId = (int)$request->value('recordId');

        if ($recordId > 0) {
            $reviews = Review::getAll('`recordId` = ?', [$recordId], orderBy: '`createdAt` desc');
        } else {
            $reviews = Review::getAll(orderBy: '`createdAt` desc');
        }

        return $this->html([
            'reviews' => $reviews,
            'records' => Record::getAll(orderBy: '`title` asc'),
            'selectedRecordId' => $recordId,
        ]);
    }

    public function add(Request $request): Response
    {
        $review = new Review();
        $review->setRecordId((int)$request->value('recordId') ?: null);

        return $this->showForm($review, [], (string)$request->value('from'));
    }

    public function edit(Request $request): Response
    {
        $review = $this->getReviewOr404((int)$request->value('id'));
        return $this->showForm($review, [], (string)$request->value('from'));
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $review = $id > 0 ? $this->getReviewOr404($id) : new Review();

        if ($review->getUserId() === null) {
            $review->setUserId($this->user->getId());
        }
        $review->setRecordId((int)$request->post('recordId') ?: null);
        $rating = (string)$request->post('rating');
        $review->setRating(is_numeric($rating) ? (int)$rating : null);
        $review->setText(trim((string)$request->post('text')));
        if ($review->getCreatedAt() === null) {
            $review->setCreatedAt(date('Y-m-d H:i:s'));
        }

        $from = (string)$request->post('from');
        $errors = $this->validate($review);
        if (count($errors) > 0) {
            return $this->showForm($review, $errors, $from);
        }

        $review->save();
        return $this->redirectBack($from, $review->getRecordId());
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $review = $this->getReviewOr404((int)$request->post('id'));
        $recordId = $review->getRecordId();
        $review->delete();

        return $this->redirectBack((string)$request->post('from'), $recordId);
    }

    private function showForm(Review $review, array $errors, string $from): Response
    {
        return $this->html([
            'review' => $review,
            'records' => Record::getAll(orderBy: '`title` asc'),
            'errors' => $errors,
            'from' => $from,
        ], 'form');
    }

    private function redirectBack(string $from, ?int $recordId): Response
    {
        if ($from === 'record' && $recordId !== null) {
            return $this->redirect($this->url('record.detail', ['id' => $recordId]));
        }
        return $this->redirect($this->url('review.index'));
    }

    private function canManage(Review $review): bool
    {
        return $this->isAdmin() || $review->getUserId() === $this->user->getId();
    }

    private function getReviewOr404(int $id): Review
    {
        $review = Review::getOne($id);
        if ($review === null) {
            throw new HttpException(404);
        }
        return $review;
    }

    /**
     * @return string[]
     */
    private function validate(Review $review): array
    {
        $errors = [];
        if ($review->getRecordId() === null || Record::getOne($review->getRecordId()) === null) {
            $errors[] = 'Vyberte platňu, ku ktorej recenzia patrí.';
        }
        $rating = $review->getRating();
        if ($rating === null || $rating < 1 || $rating > 5) {
            $errors[] = 'Hodnotenie musí byť číslo od 1 do 5.';
        }
        $textLength = mb_strlen($review->getText());
        if ($textLength < 5 || $textLength > 1000) {
            $errors[] = 'Text recenzie musí mať 5 až 1000 znakov.';
        }
        return $errors;
    }
}
