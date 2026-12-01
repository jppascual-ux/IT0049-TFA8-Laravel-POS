<?php

/*
|--------------------------------------------------------------------------
| Activities shown on the home page and on /tfa/{number}
|--------------------------------------------------------------------------
| Each entry describes what that TFA added to the Laravel POS and where to
| see it. Edit the text here if your own TFA5–TFA7 covered something else.
*/

return [

    5 => [
        'number' => 5,
        'theme' => 'pages',
        'title' => 'Rebuilt in Laravel',
        'short' => 'Pages',
        'tagline' => 'The POS moves from CodeIgniter to Laravel.',
        'summary' => 'TFA5 rebuilt the point-of-sale app in Laravel with Blade layouts: a landing page, an about page, and pages for customer and user accounts.',
        'features' => [
            ['label' => 'Landing page', 'text' => 'Choose an activity to open.', 'route' => 'home', 'protected' => false],
            ['label' => 'About page', 'text' => 'What the POS is and who built it.', 'route' => 'about', 'protected' => false],
            ['label' => 'Customer Accounts', 'text' => 'The customer list page.', 'route' => 'customers.index', 'protected' => true],
            ['label' => 'User Accounts', 'text' => 'The user list page.', 'route' => 'users.index', 'protected' => true],
        ],
        'code' => [
            ['file' => 'resources/views/layouts/app.blade.php', 'code' => <<<'BLADE'
<body>
    @include('layouts.navigation')

    <main>
        {{ $slot }}
    </main>
</body>
BLADE],
        ],
    ],

    6 => [
        'number' => 6,
        'theme' => 'data',
        'title' => 'Records in MySQL',
        'short' => 'Database',
        'tagline' => 'Customers and users are stored in a real database.',
        'summary' => 'Records live in MySQL. Migrations define the tables, Eloquent models read and write them, and seeders fill in sample data.',
        'features' => [
            ['label' => 'Customer Accounts', 'text' => 'Read from the customers table with Eloquent.', 'route' => 'customers.index', 'protected' => true],
            ['label' => 'User Accounts', 'text' => 'Read from the users table with Eloquent.', 'route' => 'users.index', 'protected' => true],
        ],
        'code' => [
            ['file' => 'database/migrations/2026_12_01_000000_create_customers_table.php', 'code' => <<<'PHP'
Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->string('full_name', 100);
    $table->string('email', 100);
    $table->string('phone', 20)->nullable();
    $table->timestamps();
});
PHP],
        ],
    ],

    7 => [
        'number' => 7,
        'theme' => 'form',
        'title' => 'Forms that check their input',
        'short' => 'Forms',
        'tagline' => 'Add and edit records with validation.',
        'summary' => 'Customers and users can be added, edited and deleted. Form Requests validate every submission, show clear errors, and keep what you typed.',
        'features' => [
            ['label' => 'New customer', 'text' => 'Full name and a valid email are required.', 'route' => 'customers.create', 'protected' => true],
            ['label' => 'New user', 'text' => 'Unique email; password typed twice.', 'route' => 'users.create', 'protected' => true],
        ],
        'code' => [
            ['file' => 'app/Http/Requests/StoreCustomerRequest.php', 'code' => <<<'PHP'
public function rules(): array
{
    return [
        'full_name' => ['required', 'string', 'max:100'],
        'email'     => ['required', 'string', 'email', 'max:100'],
        'phone'     => ['nullable', 'string', 'max:20'],
    ];
}
PHP],
        ],
    ],

    8 => [
        'number' => 8,
        'theme' => 'access',
        'title' => 'Locking it down',
        'short' => 'Resource + Auth',
        'tagline' => 'One route per resource. Only logged-in staff get in.',
        'summary' => 'TFA8 replaced the manual CRUD routes with Route::resource() and resource controllers, installed Laravel Breeze for login and registration, and put the customer and user pages behind the auth middleware.',
        'features' => [
            ['label' => 'Log in', 'text' => 'Demo account: admin@pos.test / password123.', 'route' => 'login', 'protected' => false],
            ['label' => 'Register', 'text' => 'Create your own account with Breeze.', 'route' => 'register', 'protected' => false],
            ['label' => 'Customer Accounts', 'text' => 'Logged out, this sends you to the login page.', 'route' => 'customers.index', 'protected' => true],
            ['label' => 'User Accounts', 'text' => 'All seven resource actions, behind auth.', 'route' => 'users.index', 'protected' => true],
        ],
        'outcomes' => [
            ['text' => 'Refactor manually defined CRUD routes into a single resource route and a resource controller.', 'where' => 'routes/web.php, CustomerController, UserController'],
            ['text' => 'Install and configure Laravel Breeze to scaffold authentication.', 'where' => 'routes/auth.php, app/Http/Controllers/Auth'],
            ['text' => 'Protect routes so only an authenticated user can manage customer and user records.', 'where' => "Route::middleware('auth')->group(…)"],
            ['text' => 'Verify access control by testing protected pages logged out and logged in.', 'where' => 'tests/Feature/AccessControlTest.php'],
        ],
        'requirements' => [
            ['text' => 'Customer routes refactored into one Route::resource() and a resource controller.', 'evidence' => 'customers.index, create, store, show, edit, update, destroy', 'route' => 'customers.index'],
            ['text' => 'User routes refactored the same way.', 'evidence' => 'users.index, create, store, show, edit, update, destroy', 'route' => 'users.index'],
            ['text' => 'Laravel Breeze installed for login and registration.', 'evidence' => 'Breeze 2 (Blade stack)', 'route' => 'login'],
            ['text' => 'auth middleware applied to the customer and user routes.', 'evidence' => "Route::middleware('auth')->group(…)", 'route' => 'customers.create'],
            ['text' => 'Logged out → redirected to /login; logged in → the page loads.', 'evidence' => '61 passing tests: 36 written for TFA8 plus Breeze’s own', 'route' => 'users.create'],
        ],
        'code' => [
            ['file' => 'routes/web.php', 'code' => <<<'PHP'
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    // each line = index, create, store, show, edit, update, destroy
    Route::resource('customers', CustomerController::class);
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';   // Breeze: login, register, logout
PHP],
            ['file' => 'app/Http/Controllers/CustomerController.php', 'code' => <<<'PHP'
public function store(StoreCustomerRequest $request): RedirectResponse
{
    $customer = Customer::create($request->validated());

    return redirect()->route('customers.show', $customer)
        ->with('status', 'Customer added.');
}

public function destroy(Customer $customer): RedirectResponse
{
    $customer->delete();

    return redirect()->route('customers.index')
        ->with('status', 'Customer deleted.');
}
PHP],
        ],
    ],

];
