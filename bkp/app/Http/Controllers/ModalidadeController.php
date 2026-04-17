<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Modalidade;

class ModalidadeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $modalidades = Modalidade::all();
        return view('modalidade.index', compact('modalidades'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('modalidade.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validateData($request);

        $modalidade = new Modalidade();
        $modalidade->descricao = $request->descricao;
        $modalidade->qtd_titulares = $request->qtd_titulares;
        $modalidade->qtd_reservas = $request->qtd_reservas;
        $modalidade->save();

        return redirect()->route('modalidade.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $modalidade = Modalidade::findOrFail($id);
        return view('modalidade.show', compact('modalidade'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $modalidade = Modalidade::findOrFail($id);
        return view('modalidade.edit', compact('modalidade'));  
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validateData($request);

        $modalidade = Modalidade::findOrFail($id);
        $modalidade->descricao = $request->descricao;
        $modalidade->qtd_titulares = $request->qtd_titulares;
        $modalidade->qtd_reservas = $request->qtd_reservas;
        $modalidade->update();

        return redirect()->route('modalidade.show', ['id', $modalidade->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $modalidade = Modalidade::findOrFail($id);
        $modalidade->delete();
        return redirect()->route('modalidade.index');
    }

    /**
     * Valida as informações vindas do formulario
     */
    private function validateData(Request $request)
    {
        $regras = [
            'descricao'     =>  'required',
            'qtd_titulares' =>  'required|min:1',
            'qtd_reservas'  =>  'required'
        ];
        $mensagens = [
            'descricao.required' => 'Descricao é obrigatória',
            'qtd_titulares.required' => 'A quantidade de titulares é obrigatório',
            'qtd_titulares.min' => 'A quantidade de titulares mínima é 1',
            'qtd_reservas.required' => 'A quantidade de reservas é obrigatório'
        ];
        $request->validate($regras,$mensagens);
    }
}
