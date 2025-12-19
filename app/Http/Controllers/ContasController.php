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

    ->join('users', 'contas.dono', '=', 'users.id')
    ->select(
        'contas.*',
        'users.name as name',
    )
    ->where('contas.dono', $dono)
    ->get();

    return response()->json($contas);
}

public function fetchSaldo(Request $request){

    $user_id = $request->user()->id;

    $saldo = DB::table('users')
    ->select(
        'users.saldo as saldo',
    )
    ->where('users.id', $user_id)
    ->get();

    return response()->json($saldo);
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

        DB::table('users')
            ->where('id', $dono)
            ->decrement('saldo',$valor);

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

public function deleteConta(Request $request){

    $conta_id = $request->input('conta_id');
    $conta_valor = $request->input('valor');
    $user_id = $request->user()->id;

    try{
       DB::transaction(function () use ($conta_id, $conta_valor, $user_id) {
        // 1. Deleta a conta
        DB::table('contas')->where('id', $conta_id)->delete();

        // 2. Adiciona o valor ao saldo atual do usuário
        DB::table('users')
            ->where('id', $user_id)
            ->increment('saldo', $conta_valor);
    });
        return response()->json([
            'message' => 'Conta deletada com sucesso!'
        ], 201);

    } catch (Exception $e){
        return response()->json([
            'message' => 'Ocorreu um erro ao salvar a conta.',
            'error' => $e->getMessage()
        ], 500);
    }
}
}