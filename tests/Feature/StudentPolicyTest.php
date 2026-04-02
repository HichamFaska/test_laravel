<?php

namespace Tests\Feature;

use App\Models\Filiere;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_cannot_create_a_student(): void
    {
        $teacher = User::factory()->create([
            'role' => 'teacher',
        ]);

        $filiere = Filiere::factory()->create();

        $response = $this
            ->actingAs($teacher)
            ->post(route('students.store'), [
                'first_name' => 'Sara',
                'last_name' => 'Amrani',
                'email' => 'sara@example.com',
                'phone' => '0600000000',
                'birth_date' => '2004-05-12',
                'gender' => 'female',
                'city' => 'Casablanca',
                'address' => 'Maarif',
                'photo' => 'photo.jpg',
                'filiere_id' => $filiere->id,
            ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('students', [
            'email' => 'sara@example.com',
        ]);
    }

    public function test_admin_can_create_a_student(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $filiere = Filiere::factory()->create();

        $response = $this
            ->actingAs($admin)
            ->post(route('students.store'), [
                'first_name' => 'Youssef',
                'last_name' => 'Bennani',
                'email' => 'youssef@example.com',
                'phone' => '0611111111',
                'birth_date' => '2003-09-01',
                'gender' => 'male',
                'city' => 'Rabat',
                'address' => 'Agdal',
                'photo' => 'photo.jpg',
                'filiere_id' => $filiere->id,
            ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', [
            'email' => 'youssef@example.com',
        ]);
    }
}
