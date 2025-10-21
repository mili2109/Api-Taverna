<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Models\UserToken;
use Carbon\Carbon;

class GeraTokenController extends Controller
{
    // Lista de avatares pré-definidos
    private $avataresPredefinidos = [
        'avatar_guerreiro' => 'avatares/guerreiro.png',
        'avatar_mago' => 'avatares/mago.png',
        'avatar_arqueiro' => 'avatares/arqueiro.png',
        'avatar_bardo' => 'avatares/bardo.png',
        'avatar_curandeiro' => 'avatares/curandeiro.png',
        'avatar_mercador' => 'avatares/mercador.png',
        'avatar_ferreiro' => 'avatares/ferreiro.png',
        'avatar_alquimista' => 'avatares/alquimista.png',
        'avatar_cavaleiro' => 'avatares/cavaleiro.png',
        'avatar_ladino' => 'avatares/ladino.png',
        'avatar_druida' => 'avatares/druida.png',
        'avatar_necromante' => 'avatares/necromante.png'
    ];
    
    public function gerauser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'cpf' => 'required',
            'data_nascimento' => 'required|date',
            'password' => 'required|string|min:6',
        ]);

    

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'cpf' => $request->cpf,
            'data_nascimento' => $request->data_nascimento,
            'password' => Hash::make($request->password),
            'validado' => 'N',
            'codigo' => rand(1000, 9999),
         
        ]);
        Mail::to($user->email)->send(new WelcomeMail($user));

      

        // Criar token
        $usertoken = UserToken::updateOrCreate(
            ['user_id' => $user->id],
            [
                'token' => md5($request->password . $request->email . Carbon::now()),
                'valido_ate' => Carbon::now()->addDays(7)
            ]
        );

        return response()->json([
            'message' => 'Usuário registrado com sucesso.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'token' => $usertoken->token,
                'validado' => $user->validado,
                'codigo' => $user->codigo
            ],
        ], 201);
    }

    // Login
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciais inválidas.'], 401);
        }

        // Deletar tokens antigos
        UserToken::where('user_id', $user->id)->delete();

        // Criar novo token
        $usertoken = new UserToken();
        $usertoken->user_id = $user->id;
        $usertoken->token = md5($request->password . $request->email . Carbon::now());
        $usertoken->valido_ate = Carbon::now()->addDays(7);
        $usertoken->save();

        return response()->json([
            'message' => 'Login realizado com sucesso.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'foto' => $user->foto ? asset($user->foto) : asset($this->avataresPredefinidos['avatar_guerreiro']),
                'token' => $usertoken->token,
                'validado' => $user->validado,
                'codigo' => $user->codigo
            ],
        ])->cookie('token', $usertoken->token, 60*24*7);
    }

    // Validar email pelo código
    public function validar_email($codigo)
    {
        $user = User::where('codigo', $codigo)->first();

        if ($user) {
            $user->validado = 'S';
            $user->save();
            return view("mail.verificado")->with('usuario', $user)->with("achou", "S");
        } else {
            return view("mail.nao_verificado")->with('usuario', new User())->with("achou", "N");
        }
    }

    // Retornar dados do usuário logado
    public function getUser(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'guest' => true,
                'message' => 'Usuário não autenticado.'
            ], 200);
        }

        $userToken = UserToken::where('token', $token)
            ->where('valido_ate', '>=', Carbon::now())
            ->first();

        if (!$userToken) {
            return response()->json([
                'guest' => true,
                'message' => 'Token inválido ou expirado.'
            ], 200);
        }

        $user = User::find($userToken->user_id);

        if (!$user) {
            return response()->json([
                'guest' => true,
                'message' => 'Usuário não encontrado.'
            ], 200);
        }

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'cpf' => $user->cpf,
            'data_nascimento' => $user->data_nascimento,
            'foto' => $user->foto ? asset($user->foto) : asset($this->avataresPredefinidos['avatar_guerreiro']),
            'created_at' => $user->created_at,
            'validado' => $user->validado
        ]);
    }

    // Retornar lista de avatares disponíveis
    public function getAvatares(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'guest' => true,
                'message' => 'Usuário não autenticado.'
            ], 200);
        }

        $userToken = UserToken::where('token', $token)
            ->where('valido_ate', '>=', Carbon::now())
            ->first();

        if (!$userToken) {
            return response()->json([
                'guest' => true,
                'message' => 'Token inválido ou expirado.'
            ], 200);
        }

        // Preparar lista de avatares com URLs completas
        $avatares = [];
        foreach ($this->avataresPredefinidos as $key => $path) {
            $avatares[$key] = asset($path);
        }

        return response()->json([
            'avatares' => $avatares
        ]);
    }

    // Atualizar avatar do usuário
    public function atualizarAvatar(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Token não fornecido.'], 401);
        }

        $userToken = UserToken::where('token', $token)
            ->where('valido_ate', '>=', Carbon::now())
            ->first();

        if (!$userToken) {
            return response()->json(['message' => 'Token inválido ou expirado.'], 401);
        }

        $user = User::find($userToken->user_id);

        if (!$user) {
            return response()->json(['message' => 'Usuário não encontrado.'], 404);
        }

        $request->validate([
            'avatar' => 'required|string|in:' . implode(',', array_keys($this->avataresPredefinidos))
        ]);

        $avatarSelecionado = $request->avatar;

        if (!array_key_exists($avatarSelecionado, $this->avataresPredefinidos)) {
            return response()->json(['message' => 'Avatar inválido.'], 400);
        }

        // Atualizar avatar do usuário
        $user->foto = $this->avataresPredefinidos[$avatarSelecionado];
        $user->save();

        return response()->json([
            'message' => 'Avatar atualizado com sucesso.',
            'foto' => asset($user->foto),
        ], 200);
    }

    // Atualizar nome do usuário
    public function atualizarNome(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Token não fornecido.'], 401);
        }

        $userToken = UserToken::where('token', $token)
            ->where('valido_ate', '>=', Carbon::now())
            ->first();

        if (!$userToken) {
            return response()->json(['message' => 'Token inválido ou expirado.'], 401);
        }

        $user = User::find($userToken->user_id);

        if (!$user) {
            return response()->json(['message' => 'Usuário não encontrado.'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        // Atualizar nome do usuário
        $user->name = $request->name;
        $user->save();

        return response()->json([
            'message' => 'Nome atualizado com sucesso.',
            'name' => $user->name,
        ], 200);
    }

    // Logout
    public function destroy(Request $request)
    {
        $token = $request->bearerToken();

        if ($token) {
            UserToken::where('token', $token)->delete();
        }

        return response()->json(['message' => 'Logout realizado com sucesso.'], 200);
    }
}