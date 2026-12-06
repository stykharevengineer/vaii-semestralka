<?php

namespace App\Controllers;

use App\Core\AppController;
use App\Models\Record;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class RecordController extends AppController
{
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index', 'detail' => true,
            'add', 'edit', 'save', 'delete' => $this->requireLogin($request) && $this->isAdmin(),
            default => false,
        };
    }

    public function index(Request $request): Response
    {
        $records = Record::getAll(orderBy: '`title` asc');
        return $this->html(['records' => $records]);
    }

    public function detail(Request $request): Response
    {
        $record = $this->getRecordOr404((int)$request->value('id'));
        return $this->html(['record' => $record]);
    }

    public function add(Request $request): Response
    {
        return $this->html(['record' => new Record(), 'errors' => []], 'form');
    }

    public function edit(Request $request): Response
    {
        $record = $this->getRecordOr404((int)$request->value('id'));
        return $this->html(['record' => $record, 'errors' => []], 'form');
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $record = $id > 0 ? $this->getRecordOr404($id) : new Record();

        $record->setTitle(trim((string)$request->post('title')));
        $record->setArtist(trim((string)$request->post('artist')));
        $record->setGenre(trim((string)$request->post('genre')));
        $year = trim((string)$request->post('releaseYear'));
        $record->setReleaseYear(is_numeric($year) ? (int)$year : null);
        $record->setDescription(trim((string)$request->post('description')));

        $errors = $this->validate($record);
        if (count($errors) > 0) {
            return $this->html(['record' => $record, 'errors' => $errors], 'form');
        }

        $record->save();
        return $this->redirect($this->url('record.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $record = $this->getRecordOr404((int)$request->post('id'));
        $record->delete();
        return $this->redirect($this->url('record.index'));
    }

    private function getRecordOr404(int $id): Record
    {
        $record = Record::getOne($id);
        if ($record === null) {
            throw new HttpException(404);
        }
        return $record;
    }

    private function validate(Record $record): array
    {
        $errors = [];
        if ($record->getTitle() === '' || mb_strlen($record->getTitle()) > 150) {
            $errors[] = 'Názov platne je povinný a môže mať najviac 150 znakov.';
        }
        if ($record->getArtist() === '' || mb_strlen($record->getArtist()) > 150) {
            $errors[] = 'Interpret je povinný a môže mať najviac 150 znakov.';
        }
        if ($record->getGenre() === '' || mb_strlen($record->getGenre()) > 50) {
            $errors[] = 'Žáner je povinný a môže mať najviac 50 znakov.';
        }
        $year = $record->getReleaseYear();
        if ($year === null || $year < 1900 || $year > (int)date('Y')) {
            $errors[] = 'Rok vydania musí byť číslo od 1900 do ' . date('Y') . '.';
        }
        return $errors;
    }
}
