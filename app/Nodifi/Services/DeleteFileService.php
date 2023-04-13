<?php

namespace App\Nodifi\Services;

use App\Models\Application\Application;
use App\Nodifi\Service;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DeleteFileService extends Service
{
    protected $name = 'delete-file';

    public function runService()
    {
        $this->validate();

        if (Storage::exists("files/{$this->data('application')}/{$this->data('file')}")) {
            Storage::delete("files/{$this->data('application')}/{$this->data('file')}");
        }

        $this->responseData = [
            'message' => "File {$this->data('file')} has been successfully deleted.",
        ];
    }

    protected function validate(): array
    {
        return Validator::validate($this->data(), [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'file' => [
                'required',
                'string',
            ],
        ]);
    }
}
