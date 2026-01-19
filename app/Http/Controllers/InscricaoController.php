<?php

namespace App\Http\Controllers;

use App\Models\Inscricao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class InscricaoController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new Inscricao();
    }

    public function showForm()
    {
        try {
            $formData = Inscricao::getFormData();

            return view('inscricao.form', [
                'inscricao' => $formData,
                'provincias' => $formData['provincia'] ?? [],
                'regimes' => $formData['regime'] ?? [],
                'cursos' => $formData['curso'] ?? [],
                'locaisCandidatura' => $formData['local_candidatura'] ?? [],
                'escolasPre' => $formData['escola_pre'] ?? [],
                'delegacoes' => $formData['delegacao'] ?? [],
                'tiposDocumento' => $formData['tipos_documento'] ?? ['Bilhete de Identidade', 'Passaporte', 'Carta de Condução', 'Outro'],
                'estadosCivis' => $formData['estados_civis'] ?? ['Solteiro', 'Casado', 'Divorciado', 'Viúvo'],
                'nacionalidades' => $formData['nacionalidades'] ?? ['Moçambicana', 'Estrangeira'],
                'secoes' => ['12A', '12B', '12C', '12D', '12E', '12F', '12G', '12H', 'Outra']
            ]);
            
        } catch (\Exception $e) {
            Log::error("Erro ao carregar formulário de inscrição: " . $e->getMessage());
            
            return view('errors.form-error', [
                'message' => 'Ocorreu um erro ao carregar o formulário de inscrição.',
                'backUrl' => '/candidato/dashboard'
            ]);
        }
    }

    public function showUpdateForm()
    {
        try {
            $formData = Inscricao::getFormData();
            $hasDadosCandidato = !empty($formData);

            return view('inscricao.actualizar', [
                'inscricao'        => $formData,
                'provincias'       => $formData['provincia'] ?? [],
                'regimes'          => $formData['regime'] ?? [],
                'cursos'           => $formData['curso'] ?? [],
                'locaisCandidatura'=> $formData['local_candidatura'] ?? [],
                'escolasPre'       => $formData['escola_pre'] ?? [],
                'delegacoes'       => $formData['delegacao'] ?? [],
                'tiposDocumento'   => $formData['tipos_documento'] ?? ['Bilhete de Identidade', 'Passaporte', 'Carta de Condução', 'Outro'],
                'estadosCivis'     => $formData['estados_civis'] ?? ['Solteiro', 'Casado', 'Divorciado', 'Viúvo'],
                'nacionalidades'   => $formData['nacionalidades'] ?? ['Moçambicana', 'Estrangeira'],
                'secoes'           => ['12A', '12B', '12C', '12D', '12E', '12F', '12G', '12H', 'Outra'],
                'hasDadosCandidato'=> $hasDadosCandidato,
            ]);
        } catch (\Exception $e) {
            Log::error("Erro ao carregar formulário de atualização de inscrição: " . $e->getMessage());
            return view('errors.form-error', [
                'message' => 'Ocorreu um erro ao carregar o formulário de atualização.',
                'backUrl' => '/candidato/dashboard'
            ]);
        }
    }

    public function debugDatabase()
    {
        try {
            $status = Inscricao::verificarTabelas();
            
            return view('admin.debug-database', compact('status'));
            
        } catch (\Exception $e) {
            Log::error("Erro ao executar debug do banco: " . $e->getMessage());
            return response()->json(['error' => 'Erro ao verificar status do banco de dados'], 500);
        }
    }

    public function processForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => ['required', 'string', 'min:2', 'max:200'],
            'apelido' => ['required', 'string', 'min:2', 'max:200'],
            'tipoDocument' => ['required', 'string'],
            'documentID' => ['required', 'string', 'min:5', 'max:200'],
            'dataNasc' => ['required', 'date'],
            'sexo' => ['required', 'string', 'in:Masculino,Feminino'],
            'estdCivil' => ['required', 'string'],
            'nacionalidade' => ['required', 'string'],
            'provNasc' => ['required', 'numeric'],
            'provResi' => ['required', 'numeric'],
            'provCandi' => ['required', 'numeric'],
            'escolaPu' => ['required', 'numeric'],
            'secao' => ['required', 'string', 'max:100'],
            'regime' => ['required', 'string', 'max:10'],
            'opcao1' => ['required', 'numeric'],
            'opcao2' => ['nullable', 'numeric'],
            'deleg' => ['required', 'numeric'],
        ]);

        if ($validator->fails()) {
            return redirect('/inscricao')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $userId = Auth::id();

        try {
            $success = Inscricao::create(array_merge($data, ['usuario_id' => $userId]));

            if ($success) {
                Session::flash('success', 'Inscrição realizada com sucesso!');
            } else {
                Session::flash('error', 'Erro ao realizar inscrição. Tente novamente.');
            }

        } catch (\Exception $e) {
            Log::error("Erro ao salvar inscrição: " . $e->getMessage());
            
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                Session::flash('error', 'Erro: Documento de identidade já cadastrado.');
            } else {
                Session::flash('error', 'Erro interno no servidor. Tente novamente.');
            }
        }

        return redirect('/inscricao');
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => ['required', 'string', 'min:2', 'max:200'],
            'apelido' => ['required', 'string', 'min:2', 'max:200'],
            'tipoDocument' => ['required', 'string'],
            'documentID' => ['required', 'string', 'min:5', 'max:200'],
            'dataNasc' => ['required', 'date'],
            'sexo' => ['required', 'string', 'in:Masculino,Feminino'],
            'estdCivil' => ['required', 'string'],
            'nacionalidade' => ['required', 'string'],
            'provNasc' => ['required', 'numeric'],
            'provResi' => ['required', 'numeric'],
            'provCandi' => ['required', 'numeric'],
            'escolaPu' => ['required', 'numeric'],
            'secao' => ['required', 'string', 'max:100'],
            'regime' => ['required', 'string', 'max:10'],
            'opcao1' => ['required', 'numeric'],
            'opcao2' => ['nullable', 'numeric'],
            'deleg' => ['required', 'numeric'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('inscricao.actualizar')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $userId = Auth::id();

        try {
            $inscricao = Inscricao::findByUserId($userId);
            if (!$inscricao) {
                Session::flash('error', 'Nenhuma inscrição encontrada para actualizar.');
                return redirect()->route('inscricao.actualizar');
            }

            $inscricao->fill($data);
            $inscricao->save();

            Session::flash('success', 'Inscrição actualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error("Erro ao actualizar inscrição: " . $e->getMessage());
            Session::flash('error', 'Erro interno ao actualizar inscrição. Tente novamente.');
        }

        return redirect()->route('inscricao.actualizar');
    }
}