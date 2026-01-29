<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Education;
use App\Models\Experience;
use App\Models\GalleryImage;
use App\Models\Section;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SectionSeeder::class,
        ]);

        // Create roles and permissions for admin guard
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'admin']
        );
        Role::firstOrCreate(
            ['name' => 'user', 'guard_name' => 'web']
        );

        // Create permissions for admin guard
        $permissions = [
            'view users',
            'create users',
            'edit users',
            'delete users',
            'view resumes',
            'create resumes',
            'edit resumes',
            'delete resumes',
            'view sections',
            'create sections',
            'edit sections',
            'delete sections',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Assign all permissions to admin role
        $adminRole->givePermissionTo(Permission::where('guard_name', 'admin')->get());

        // Create admin user
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@profile.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('123456'),
                'type' => 'admin',
            ]
        );
        $admin->assignRole('admin');

        // Seed fake data: users, resumes, educations, experiences, gallery images
        $users = User::factory()->count(8)->create();

        $sections = Section::orderBy('id')->get();

        foreach ($users as $user) {
            $resumeCount = rand(1, 2);
            for ($r = 0; $r < $resumeCount; $r++) {
                $resume = $user->resumes()->create([
                    'title' => fake()->randomElement([
                        'Professional Resume',
                        'My CV',
                        fake()->jobTitle() . ' Resume',
                        $user->name . '\'s Portfolio',
                    ]),
                ]);

                // Attach all sections with order (like Filament CreateResume)
                foreach ($sections as $order => $section) {
                    $resume->sections()->attach($section->id, ['order' => $order]);
                }

                // Educations with position
                $educations = Education::factory()->count(rand(2, 4))->create(['resume_id' => $resume->id]);
                foreach ($educations as $i => $education) {
                    $education->update(['position' => $i]);
                }

                // Experiences with position
                $experiences = Experience::factory()->count(rand(2, 4))->create(['resume_id' => $resume->id]);
                foreach ($experiences as $i => $experience) {
                    $experience->update(['position' => $i]);
                }

                // Gallery images with position
                $galleryImages = GalleryImage::factory()->count(rand(3, 6))->create(['resume_id' => $resume->id]);
                foreach ($galleryImages as $i => $image) {
                    $image->update(['position' => $i]);
                }

                // Social links with position
                $socialLinks = SocialLink::factory()->count(rand(2, 4))->create(['resume_id' => $resume->id]);
                foreach ($socialLinks as $i => $link) {
                    $link->update(['position' => $i]);
                }
            }
        }
    }
}
