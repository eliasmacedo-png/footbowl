<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users a    artisan make:authfter registration.
     *
     * @var string
     */
    protected $redirectTo = '/conta';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        // Impede que o usuario tenha um email com @time ou @torneio
        if ( stristr( $data['email2'] ,'@time') || stristr( $data['email2'] ,'@torneio')  ) {

            $data['email2'] = 'error';
            return Validator::make($data, [
                'email2' => ['email']
            ], ['email2.email' => 'Email inválido']);
        }

        // Valida os demais campos
        $rules = [
            'name'      => 'required|string|max:255',
            'username'  => 'required|string|max:20|unique:users,username',
            'email2'    => 'required|string|email|max:255|unique:users,email',
			'phone2' 	=> 	'string|min:10|unique:users,phone',
            'password2' => 'required|string|min:8|confirmed',
        ];
        $messages = [
            'name.required'      =>     'Nome é obrigatório',
            'name.string'        =>     'Nome inválido',
            'name.max'           =>     'O nome não pode ter mais de 255 caracteres',
            'username.required'  =>     'Nome de usuário é obrigatório',
            'username.string'    =>     'Nome de usuário inválido',
            'username.max'       =>     'O nome de usuário não pode ter mais de 20 caracteres',
            'username.unique'    =>     'Esse nome de usuário já está sendo utilizado',
            'email2.required'    =>     'Email é obrigatório',
            'email2.string'      =>     'Email inválido',
            'email2.email'       =>     'Email inválido',
            'email2.max'         =>     'O email não pode ter mais de 255 caracteres',
            'email2.unique'      =>     'Esse email já está sendo utilizado',
            'phone2.unique'      =>     'Esse telefone já está sendo utilizado',
            'phone2.string'      =>     'Telefone inválido',
            'phone2.min'         =>     'Telefone inválido',
            'password2.required' =>     'Senha é obrigatório',
            'password2.string'   =>     'Senha inválida',
            'password2.min'      =>     'A senha deve ter no mínimo 8 caracteres',
            'password2.confirmed'=>     'A senha de confirmação não confere',
        ];

        return Validator::make($data, $rules, $messages);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'phone' => $data['phone2'],
            'email' => $data['email2'],
            'password' => Hash::make($data['password2']),
        ]);
    }
}
