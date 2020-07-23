<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class File extends Model
{
    /**
     * Remoção da verificação do campo updated_ad e created_at.
     *
     * @var Bool
     */
    public $timestamps = false;

    /**
     * Função responsável por salvar um novo arquivo no servidor.
     *
     * @param Request $request
     * @return type
     */
    public static function create(Request $request)
    {
        $file                   = new self;
        $file->usuario_id       = auth()->user() ? auth()->user()->id : null;
        $file->nome             = time() . rand(1, 100);
        $file->ext              = $request->file('file')->extension();
        $file->nome_original    = $file->nome . '.'. $file->ext;
        $file->ip               = $request->ip();
        $file->data_cadastro    = date('Y-m-d H:i:s');
        $file->save();

        $path = Storage::putFileAs("public/arquivos/{$file->id}", $request->file('file'), $file->nome_original);

        return !empty($path) ? $file : null;
    }

    /**
     * Função responsável por retornar a url publica do arquivo.
     */
    public function getUrl()
    {
        return Storage::url("public/arquivos/{$this->id}/{$this->nome}.{$this->ext}");
    }
}
