<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RbacCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $permissions = [
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',
            'product-list',
            'product-create',
            'product-edit',
            'product-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }

    public function test_guest_routes_render_and_protected_routes_redirect(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);

        $this->get('/home')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
        $this->get('/roles')->assertRedirect('/login');
        $this->get('/products')->assertRedirect('/login');
    }

    public function test_admin_can_access_dashboard_and_crud_modules(): void
    {
        $admin = User::factory()->create();
        $role = Role::create(['name' => 'Admin']);
        $role->syncPermissions(Permission::pluck('id')->all());
        $admin->assignRole($role);

        $this->actingAs($admin);

        $this->get('/')->assertStatus(200)->assertSee(route('home'));
        $this->get('/home')->assertStatus(200)->assertSee('Usuarios')->assertSee('Roles')->assertSee('Productos');

        // Users CRUD
        $this->get('/users')->assertStatus(200)->assertDontSee('Ezoic');
        $this->get('/users/create')->assertStatus(200);
        $this->post('/users', [
            'name' => 'Nuevo Usuario',
            'email' => 'nuevo@example.com',
            'password' => 'secret123',
            'confirm-password' => 'secret123',
            'roles' => ['Admin'],
        ])->assertRedirect('/users');

        $createdUser = User::where('email', 'nuevo@example.com')->firstOrFail();
        $this->get("/users/{$createdUser->id}")->assertStatus(200);
        $this->get("/users/{$createdUser->id}/edit")->assertStatus(200);
        $this->put("/users/{$createdUser->id}", [
            'name' => 'Usuario Editado',
            'email' => 'nuevo@example.com',
            'roles' => ['Admin'],
        ])->assertRedirect('/users');
        $this->assertDatabaseHas('users', ['id' => $createdUser->id, 'name' => 'Usuario Editado']);

        // Roles CRUD
        $this->get('/roles')->assertStatus(200);
        $this->get('/roles/create')->assertStatus(200);
        $permId = Permission::where('name', 'product-list')->firstOrFail()->id;
        $this->post('/roles', [
            'name' => 'Editor',
            'permission' => [$permId],
        ])->assertRedirect('/roles');

        $editorRole = Role::where('name', 'Editor')->firstOrFail();
        $this->get("/roles/{$editorRole->id}")->assertStatus(200);
        $this->get("/roles/{$editorRole->id}/edit")->assertStatus(200);
        $this->put("/roles/{$editorRole->id}", [
            'name' => 'Editor Updated',
            'permission' => [$permId],
        ])->assertRedirect('/roles');
        $this->delete("/roles/{$editorRole->id}")->assertRedirect('/roles');
        $this->delete("/users/{$createdUser->id}")->assertRedirect('/users');

        // Products CRUD
        $this->get('/products')->assertStatus(200);
        $this->get('/products/create')->assertStatus(200);
        $this->post('/products', [
            'name' => 'Producto Demo',
            'detail' => 'Detalle del producto',
        ])->assertRedirect('/products');

        $product = Product::where('name', 'Producto Demo')->firstOrFail();
        $this->get("/products/{$product->id}")->assertStatus(200);
        $this->get("/products/{$product->id}/edit")->assertStatus(200);
        $this->put("/products/{$product->id}", [
            'name' => 'Producto Editado',
            'detail' => 'Detalle actualizado',
        ])->assertRedirect('/products');
        $this->delete("/products/{$product->id}")->assertRedirect('/products');
    }

    public function test_user_without_permissions_is_forbidden_from_roles_and_products(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/home')->assertStatus(200);
        $this->get('/roles')->assertStatus(403);
        $this->get('/products')->assertStatus(403);
    }
}
