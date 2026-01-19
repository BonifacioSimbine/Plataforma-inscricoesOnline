<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class DocumentosController extends Controller
{
    public function showDocumentos()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        try {
            $documentos = Documento::where('user_id', $user->id)->get();

            return view('documentos.list', [
                'documentos' => $documentos
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao carregar documentos: " . $e->getMessage());
            Session::flash('error', 'Erro ao carregar documentos.');
            return redirect('/candidato/dashboard');
        }
    }

    public function uploadDocumento(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        Log::info("=== INICIANDO UPLOAD ===");
        Log::info("User ID: " . $user->id);
        Log::info("Files: " . print_r($request->file(), true));
        Log::info("Post: " . print_r($request->all(), true));

        $validator = Validator::make($request->all(), [
            'tipo' => ['required', 'in:bi,certificado,foto,outro'],
            'documento' => ['required', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'] // 5MB
        ]);

        if ($validator->fails()) {
            return redirect('/candidato/documentos')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $file = $request->file('documento');
            $tipo = $request->input('tipo');

           
            $filename = 'doc_' . $user->id . '_' . time() . '_' . $tipo . '.' . $file->getClientOriginalExtension();
            
            
            $path = $file->storeAs('documentos', $filename, 'public');

            
            $documento = Documento::create([
                'user_id' => $user->id,
                'tipo' => $tipo,
                'nome_arquivo' => $file->getClientOriginalName(),
                'caminho_arquivo' => $path,
                'tamanho' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'status' => 'pendente'
            ]);

            Session::flash('success', 'Documento enviado com sucesso!');

        } catch (\Exception $e) {
            Log::error("Erro no upload: " . $e->getMessage());
            Session::flash('error', 'Erro ao enviar documento: ' . $e->getMessage());
        }

        return redirect('/candidato/documentos');
    }

    public function downloadDocumento($documentoId)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        try {
            $documento = Documento::where('id', $documentoId)
                ->where('user_id', $user->id)
                ->first();

            if (!$documento) {
                Session::flash('error', 'Documento não encontrado.');
                return redirect('/candidato/documentos');
            }

            if (!Storage::disk('public')->exists($documento->caminho_arquivo)) {
                Session::flash('error', 'Arquivo não encontrado.');
                return redirect('/candidato/documentos');
            }

            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk('public');

            return $disk->download(
                $documento->caminho_arquivo,
                $documento->nome_arquivo
            );

        } catch (\Exception $e) {
            Log::error("Erro ao baixar documento: " . $e->getMessage());
            Session::flash('error', 'Erro ao baixar documento.');
            return redirect('/candidato/documentos');
        }
    }
}