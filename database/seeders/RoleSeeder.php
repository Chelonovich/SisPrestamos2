<?php
// database/seeders/RoleSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear roles usando Spatie
        $admin = Role::create(['name' => 'ADMINISTRADOR']);

        //rutas para configuraciones
        Permission::create(['name' => 'admin.configuracion.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.configuracion.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.configuracion.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.configuracion.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.configuracion.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.configuracion.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.configuracion.destroy'])->syncRoles([$admin]); 

        //rutas para roles
        Permission::create(['name' => 'admin.roles.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.asignar_roles'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.update_asignar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.destroy'])->syncRoles([$admin]); 

        //rutas para usuarios
        Permission::create(['name' => 'admin.usuarios.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.destroy'])->syncRoles([$admin]); 
        
        //rutas para prestamos
        Permission::create(['name' => 'prestamos.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'prestamos.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'prestamos.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'prestamos.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'prestamos.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'prestamos.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'prestamos.destroy'])->syncRoles([$admin]);

        //rutas para devoluciones
        Permission::create(['name' => 'devoluciones.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'devoluciones.devolver'])->syncRoles([$admin]);   

        //rutas para equipos
        Permission::create(['name' => 'equipos.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'equipos.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'equipos.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'equipos.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'equipos.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'equipos.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'equipos.destroy'])->syncRoles([$admin]);

        // rutas para notificaciones
        Permission::create(['name' => 'notificaciones.index'])->syncRoles([$admin]);    

        // rutas para reportes
        Permission::create(['name' => 'reportes.index'])->syncRoles([$admin]);  
        Permission::create(['name' => 'reportes.pendientes'])->syncRoles([$admin]);
        Permission::create(['name' => 'reportes.historico'])->syncRoles([$admin]);
        Permission::create(['name' => 'reportes.filtrar'])->syncRoles([$admin]);
    }
}