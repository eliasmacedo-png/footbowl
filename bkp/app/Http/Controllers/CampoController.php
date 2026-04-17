<?php

namespace App\Http\Controllers;

use App\Campo;
use App\Multimidia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\File;

class CampoController extends Controller
{
    public function store(Request $request)
    {
        $regras = [
            'name'      =>  'required|min:3',
            'estado'    =>  'required',
            'cidade'    =>  'required',
            'bairro'    =>  'required',
            'nome_responsavel'    =>  'required',
            'contato'    =>  'required'
        ];
        $mensagens = [
            'nome.required'     => 'Nome é obrigatório',
            'nome.min'          => 'O nome deve ter no minimo 3 caracteres',
            'estado.required'   => 'Estado é obrigatório',
            'cidade.required'   => 'Cidade é obrigatório',
            'bairro.required'   => 'Bairro é obrigatório',
            'nome_responsavel.required'   => 'Nome do responsável é obrigatório',
            'contato.required'   => 'Contato é obrigatório'
        ];
        $request->validate($regras, $mensagens);

        $fileName = null;
        $boo = false;
        $fileNameArray = [];
        if ($request->arquivo != null) {

            $imagemimes = ['image/png', 'image/bmp', 'image/jpeg', 'image/gif']; //Add more mimes that you want to support

            // Realiza a validacao de todos os arquivos  
            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                if (sizeof($request->arquivo) > 6)
                    return redirect()->back()
                        ->withErrors("O máximo de imagens é 6!");

                $getID3 = new \getID3;
                $file = $getID3->analyze($request->arquivo[$i]);
                // Validate image
                if (in_array($file['mime_type'], $imagemimes)) {

                    if ($this->formatBytes($file['filesize'], 'M') > 4)
                        return redirect()->back()
                            ->withErrors("O arquivo de imagem é muito grande! O tamanho máximo é 4MB");
                } else
                    return redirect()->back()
                        ->withErrors("O arquivo precisa ser uma imagem ou um vídeo!");
            }

            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                $fileName = 'campo-' . date("Y_m_d-H_i_s") . '-mult-' . $i . '.' . $request->arquivo[$i]->extension();

                $upload = Storage::putFileAs('public/campo', $request->arquivo[$i], $fileName);

                if (!$upload) {
                    return redirect()
                        ->back()
                        ->with('error', 'Falha ao fazer upload')
                        ->withInput();
                }

                array_push($fileNameArray, $fileName);
            }
            $boo = true;
        }

        $campo = new Campo();

        $campo->name = $request->name;
        $campo->state_id = $request->estado;
        $campo->cidade_id = $request->cidade;
        $campo->bairro = $request->bairro;
        $campo->time_id = Auth::user()->time->id;
        $campo->nome_responsavel = $request->nome_responsavel;
        $campo->contato = $request->contato;
        $campo->save();

        if ($boo) {
            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                $multimdia = new Multimidia();

                $multimdia->campo_id = $campo->id;
                $multimdia->nome_arquivo = $fileNameArray[$i];
                $multimdia->tipo = 'image';

                $multimdia->save();
            }
        }

        return redirect()->back()
            ->withSuccess('Campo criado com sucesso!');
    }

    public function update(Request $request, $id)
    {
        $regras = [
            'name'      =>  'required|min:3',
            'estado'    =>  'required',
            'cidade'    =>  'required',
            'bairro'    =>  'required|min:3',
            'nome_responsavel'    =>  'required',
            'contato'    =>  'required'
        ];
        $mensagens = [
            'nome.required'     => 'Nome é obrigatório',
            'nome.min'          => 'O nome deve ter no minimo 3 caracteres',
            'estado.required'   => 'Estado é obrigatório',
            'cidade.required'   => 'Cidade é obrigatório',
            'bairro.required'   => 'Bairro é obrigatório',
            'bairro.min'        => 'O bairro deve ter no minimo 3 caracteres',
            'nome_responsavel.required'   => 'Nome do responsável é obrigatório',
            'contato.required'   => 'Contato é obrigatório'
        ];
        $request->validate($regras, $mensagens);

        /*
        if ($request->foto_cortada) {
            $base64File = $request->foto_cortada;
            $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64File));
            $tmpFilePath = sys_get_temp_dir() . '/' . Str::uuid()->toString();
            file_put_contents($tmpFilePath, $fileData);
            $tmpFile = new File($tmpFilePath);
            $file = new UploadedFile(
                $tmpFile->getPathname(),
                $tmpFile->getFilename(),
                $tmpFile->getMimeType(),
                0,
                true // Mark it as test, since the file isn't from real HTTP POST.
            );

            $request->merge(['foto' => $file]);

            $regras = [
                'foto'    =>  'image|mimes:jpeg,png,jpg|max:4096'
            ];
            $mensagens = [
                'foto.image'  => 'Escolha um arquivo válido para a foto',
                'foto.mimes'  => 'A imagem da foto é inválida',
                'foto.max'  => 'A imagem da foto é muito grande',
            ];
            $request->validate($regras, $mensagens);

            $fotoName = null;
            if ($request->foto != null) {
                $fotoName = 'foto-campo-' . $request->name . '-' . Auth::user()->time->id . '-' . date("Y_m_d-H_i_s-") . $request->foto->extension();
                $upload = $request->foto->storeAs('public/campo', $fotoName);

                if (!$upload) {
                    return redirect()
                        ->back()
                        ->with('error', 'Falha ao fazer upload')
                        ->withInput();
                }
            } else {
                $fotoName = 'default_campo.png';
            }
        }
        */

        $fileName = null;
        $boo = false;
        $fileNameArray = [];
        if ($request->arquivo != null) {

            $imagemimes = ['image/png', 'image/bmp', 'image/jpeg', 'image/gif']; //Add more mimes that you want to support

            // Realiza a validacao de todos os arquivos  
            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                if (sizeof($request->arquivo) > 6)
                    return redirect()->back()
                        ->withErrors("O máximo de imagens é 6!");

                $getID3 = new \getID3;
                $file = $getID3->analyze($request->arquivo[$i]);
                // Validate image
                if (in_array($file['mime_type'], $imagemimes)) {

                    if ($this->formatBytes($file['filesize'], 'M') > 4)
                        return redirect()->back()
                            ->withErrors("O arquivo de imagem é muito grande! O tamanho máximo é 4MB");
                } else
                    return redirect()->back()
                        ->withErrors("O arquivo precisa ser uma imagem ou um vídeo!");
            }


            $paths = [];
            foreach (Multimidia::where('campo_id', $id)->pluck('nome_arquivo') as $item) {
                if ($item != 'default_campo.png') {
                    $path = 'public/campo/' . $item;
                    array_push($paths, $path);
                }
            }
            Storage::delete($paths);

            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                $fileName = 'campo-' . date("Y_m_d-H_i_s") . '-mult-' . $i . '.' . $request->arquivo[$i]->extension();

                $upload = Storage::putFileAs('public/campo', $request->arquivo[$i], $fileName);

                if (!$upload) {
                    return redirect()
                        ->back()
                        ->with('error', 'Falha ao fazer upload')
                        ->withInput();
                }

                array_push($fileNameArray, $fileName);
            }
            $boo = true;
        }

        $campo = Campo::findOrFail($id);

        $campo->name = $request->name;
        $campo->state_id = $request->estado;
        $campo->cidade_id = $request->cidade;
        $campo->bairro = $request->bairro;
        $campo->time_id = Auth::user()->time->id;
        $campo->nome_responsavel = $request->nome_responsavel;
        $campo->contato = $request->contato;
        $campo->update();

        if ($boo) {
            Multimidia::where('campo_id', $campo->id)->delete();
            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                $multimdia = new Multimidia();

                $multimdia->campo_id = $campo->id;
                $multimdia->nome_arquivo = $fileNameArray[$i];
                $multimdia->tipo = 'image';

                $multimdia->save();
            }
        }

        return redirect()->back()
            ->withSuccess('Campo atualizado com sucesso!');
    }

    private function formatBytes($bytes, $to, $decimal_places = 2)
    {
        $formulas = array(
            'K' => number_format($bytes / 1024, $decimal_places),
            'M' => number_format($bytes / 1048576, $decimal_places),
            'G' => number_format($bytes / 1073741824, $decimal_places)
        );
        return isset($formulas[$to]) ? $formulas[$to] : 0;
    }

    private function legacy()
    {
        if ($request->foto_cortada) {
            $base64File = $request->foto_cortada;
            $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64File));
            $tmpFilePath = sys_get_temp_dir() . '/' . Str::uuid()->toString();
            file_put_contents($tmpFilePath, $fileData);
            $tmpFile = new File($tmpFilePath);
            $file = new UploadedFile(
                $tmpFile->getPathname(),
                $tmpFile->getFilename(),
                $tmpFile->getMimeType(),
                0,
                true // Mark it as test, since the file isn't from real HTTP POST.
            );

            $request->merge(['foto' => $file]);

            $regras = [
                'foto'    =>  'image|mimes:jpeg,png,jpg|max:4096'
            ];
            $mensagens = [
                'foto.image'  => 'Escolha um arquivo válido para a foto',
                'foto.mimes'  => 'A imagem da foto é inválida',
                'foto.max'  => 'A imagem da foto é muito grande',
            ];

            $request->validate($regras, $mensagens);
        }
        $fotoName = null;
        if ($request->foto != null) {
            $fotoName = 'foto-campo-' . $request->name . '-' . Auth::user()->time->id . '-' . date("Y_m_d-H_i_s-") . $request->foto->extension();
            $upload = $request->foto->storeAs('public/campo', $fotoName);

            if (!$upload) {
                return redirect()
                    ->back()
                    ->with('error', 'Falha ao fazer upload')
                    ->withInput();
            }
        } else {
            $fotoName = 'default_campo.png';
        }
    }
}
