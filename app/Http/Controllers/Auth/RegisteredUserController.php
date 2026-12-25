<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះ។',
            'email.required' => 'សូមបញ្ចូលអ៊ីមែល។',
            'email.email' => 'អ៊ីមែលមិនត្រឹមត្រូវ។',
            'email.unique' => 'អ៊ីមែលនេះត្រូវបានប្រើរួចហើយ។',
            'password.required' => 'សូមបញ្ចូលពាក្យសម្ងាត់។',
            'password.confirmed' => 'ពាក្យសម្ងាត់បញ្ជាក់មិនត្រូវគ្នា។',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $this->seedDefaultCategories($user);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    private function seedDefaultCategories(User $user): void
    {
        $defaults = [
            ['name' => 'ប្រាក់ខែ', 'type' => 'income'],
            ['name' => 'ប្រាក់បន្ថែម', 'type' => 'income'],
            ['name' => 'អាហារ', 'type' => 'expense'],
            ['name' => 'ការដឹកជញ្ជូន', 'type' => 'expense'],
            ['name' => 'ទូរស័ព្ទ និងអ៊ីនធឺណិត', 'type' => 'expense'],
            ['name' => 'សម្លៀកបំពាក់', 'type' => 'expense'],
            ['name' => 'កម្សាន្ត', 'type' => 'expense'],
            ['name' => 'ផ្សេងៗ', 'type' => 'expense'],
        ];

        foreach ($defaults as $cat) {
            Category::create([
                'user_id' => $user->id,
                'name' => $cat['name'],
                'type' => $cat['type'],
            ]);
        }
    }
}
