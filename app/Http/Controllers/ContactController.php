<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMail;
use App\Http\Requests\ContactRequest;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        // 1. Pega todos os dados validados
        $data = $request->validated();

        // 2. Envia o e-mail (troque 'seuemail@dominio.com' pelo seu e-mail real)
        try {
            Mail::to('contato@rtbsustentavel.com.br')->send(new ContactMail($data));
        } catch (\Exception $e) {
            // Se falhar, retorna erro 500 para o JS capturar
            return response()->json(['message' => 'Falha ao enviar e-mail.'], 500);
        }

        // 3. Retorna sucesso para o AJAX
        return response()->json(['message' => 'Mensagem enviada com sucesso!'], 200);
    }
}
