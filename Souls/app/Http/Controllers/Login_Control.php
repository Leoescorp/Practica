<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Login_Control extends Controller
{
    public function MostrarLogin() {
        if (Auth::check()) {
            $Usuarios = Auth::user();
            return match ($Usuarios->ID_Rol) {
                1 => redirect('Admin/Index'),
                default => redirect('Perfil/Index'),
            };
        }
        return view('Login.Login');
    }

    public function MostrarRegistro() {
        if (Auth::check()) {
            $Usuarios = Auth::user();
            return match ($Usuarios->ID_Rol) {
                1 => redirect('Admin/Index'),
                default => redirect('Perfil/Index'), 
            };
        }
        $TD = Documento::all();
        return view('Login.Registro', compact('TD'));
    }

    public function MostrarMensaje() {
        return view('Login.Mensaje');
    }

    public function Login(Request $Datos) {
        $Datos->validate([
            'Correo' => 'required|email',
            'Password' => 'required'
        ]);
        $Usuarios = \App\Models\Usuario::where('Correo', $Datos->Correo)->first();
        if (!$Usuarios) {
            return back()->withErrors('El correo no esta registrado.');
        }
        if (!Hash::check($Datos->Password, $Usuarios->Password)) {
            return back()->withErrors('La contraseña es incorrecta.')->withInput();
        }
        if (Auth::attempt(['Correo' => $Datos->Correo, 'password' => $Datos->Password])) {
            $User = Auth::user();
            if ($User->Actividad == 0) {
                Auth::logout();
                return back()->withErrors('Este usuario esta desactivado. Consulta con un Administrador por el motivo.');
            }
            session()->flash('Bienvenido', "Bienvenido {$User->ROL->Rol} {$User->Nombre} {$User->Apellido}.");
            return match ($User->ID_Rol) {
                1 => redirect('Admin/Index'),
                default => redirect('Perfil/Index'),
            };
        }
        return back()->withErrors('No se pudo iniciar sesión. intentelo mas tarde.');
    }

    public function Registro(Request $Datos) {
        $Datos->validate([
            'Nombre' => 'required|string|min:1|max:50',
            'Apellido' => 'required|string|min:1|max:50',
            'ID_TD' => 'required|exists:documento,ID_TD',
            'N_Documento' => 'required|digits:10|unique:usuario,N_Documento',
            'Correo' => 'required|email|unique:usuario,Correo',
            'Password' => [
                'required',
                'confirmed',
                'regex:/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*\W)(?!.* ).{8,16}$/'
            ]
        ]);
        $User = new Usuario();
        $User->Nombre = $Datos->Nombre;
        $User->Apellido = $Datos->Apellido;
        $User->ID_TD = $Datos->ID_TD;
        $User->N_Documento = $Datos->N_Documento;
        $User->Correo = $Datos->Correo;
        $User->Password = bcrypt($Datos->Password);
        $User->save();
        return view('Login.Mensaje')->with('Mensaje', "Felicidades {$User->Nombre} {$User->Apellido} ya estas registrado.");
    }

    public function Logout(){
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }

    public function LoginIndex() {
        //TD: Tipo de documento
        //ROL: Rol
        $Usuarios = Usuario::with(['TD', 'ROL'])->get();
        return view('Login.Index', compact('Usuarios'));
    }

    public function Perfil() {
        $User = Auth::user();
        return view('Login.Perfil', compact('User'));
    }
}
