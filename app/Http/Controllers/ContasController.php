<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class ContasController
{
public function getContas(Request $request){
    $contas = DB::table('contas')
        ->select(
            'contas.*',
            'users.name'
        )
        // 2. Mantém o JOIN para vincular as tabelas
        ->join('users', 'contas.dono', '=', 'users.id')
        ->get();
        
    return response()->json($contas);
}

public function getMyContas(Request $request){

    $dono = $request->user()->id;

    $contas = DB::table('contas')
    // AQUI ESTÁ A MÁGICA: Ligue a tabela 'users' onde o 'id' dela for igual ao 'dono' da conta
    ->join('users', 'contas.dono', '=', 'users.id')
    ->select(
        'contas.*',
        'users.name as nome_do_usuario' // Dica: Use um "apelido" (alias) para ficar claro no JSON
    )
    ->where('contas.dono', $dono) // É boa prática especificar de qual tabela vem o campo no where
    ->get();

return response()->json($contas);
}

public function addConta(Request $request){    
    $origem = $request->input('origem');
    $dono = $request->input('dono');
    $data = $request->input('data');
    $descricao = $request->input('descricao');
    $valor = $request->input('valor');


    try{
        $contas = DB::table('contas')
        ->insert([
            'origem' => $origem,
            'dono' => $dono,
            'data' => $data,
            'descricao' => $descricao,
            'valor' => $valor,
        ]);

        return response()->json([
            'message' => 'Conta adicionada com sucesso!'
        ], 201);

    } catch (Exception $e){
        return response()->json([
            'message' => 'Ocorreu um erro ao salvar a conta.',
            // Durante o desenvolvimento, é útil enviar o erro real para depuração.
            // Em produção, você pode querer remover a linha abaixo por segurança.
            'error' => $e->getMessage()
        ], 500);
    }
}
}