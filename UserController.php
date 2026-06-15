<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // パスワードハッシュ化に必要

class UserController extends Controller
{
    /**
     * ユーザー一覧を表示
     */
    public function index()
    {
        // パフォーマンス考慮：全件取得(all)から、1ページ20件のペジネーションに変更
        $users = User::paginate(20);

        return view('users.index', ['users' => $users]);
    }

    /**
     * ユーザーを新規登録
     */
    public function store(Request $request)
    {
        // バリデーション：適切な値が来ているかチェック
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'], // 最低8文字などの制限
        ]);

        // セキュリティ：パスワードをハッシュ化して保存
        $user = new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']); // ここでハッシュ化！
        $user->save();

        return redirect('/users')->with('status', 'ユーザーを登録しました');
    }
}
