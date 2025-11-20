<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|regex:/^[А-Яа-я\s\-]+$/u',
            'surname' => 'required|regex:/^[А-Яа-я\s\-]+$/u',
            'patronymic' => 'nullable|regex:/^[А-Яа-я\s\-]+$/u',
            'login' => 'required|unique:users|regex:/^[a-zA-Z0-9\-]+$/',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'password_repeat' => 'required|same:password',
            'rules' => 'required'
        ], [
            'name.regex' => 'Имя должно содержать только кириллицу, пробелы и тире',
            'surname.regex' => 'Фамилия должна содержать только кириллицу, пробелы и тире',
            'patronymic.regex' => 'Отчество должно содержать только кириллицу, пробелы и тире',
            'login.regex' => 'Логин должен содержать только латиницу, цифры и тире',
            'rules.required' => 'Необходимо согласие с правилами регистрации'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'patronymic' => $request->patronymic,
            'login' => $request->login,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Регистрация успешна!'
        ]);
    }
}
