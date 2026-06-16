<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class SchoolSeeder extends Seeder
{
    /**
     * Seed realistic school data for development.
     */
    public function run(): void
    {
        $classrooms = $this->seedClassrooms();

        $this->seedTeachers($classrooms);
        $this->seedStudents($classrooms);
    }

    /**
     * @return Collection<int, Classroom>
     */
    private function seedClassrooms(): Collection
    {
        $levels = [
            ['Grade 1', 'Foundational literacy, numeracy, and classroom routines.'],
            ['Grade 2', 'Core skills development with guided learning activities.'],
            ['Grade 3', 'Primary studies with reading, writing, and math fluency.'],
            ['Grade 4', 'Intermediate primary classroom with project-based tasks.'],
            ['Grade 5', 'Upper primary classroom focused on independent learning.'],
            ['Grade 6', 'Transition classroom preparing students for middle school.'],
            ['Grade 7', 'Middle school classroom with subject-based learning.'],
            ['Grade 8', 'Academic classroom for deeper science and language study.'],
            ['Grade 9', 'Preparation classroom for higher academic expectations.'],
            ['Grade 10', 'Secondary classroom with focused academic pathways.'],
            ['Grade 11', 'Advanced classroom for exam readiness and specialization.'],
            ['Grade 12', 'Graduation classroom focused on final preparation.'],
        ];

        return collect($levels)
            ->flatMap(function (array $level, int $index): array {
                return collect(['A', 'B'])
                    ->map(fn (string $section): Classroom => Classroom::query()->updateOrCreate(
                        ['name' => "{$level[0]} - Section {$section}"],
                        [
                            'description' => "{$level[1]} Section {$section}.",
                            'capacity' => 28 + (($index + ord($section)) % 8),
                        ]
                    ))
                    ->all();
            })
            ->values();
    }

    /**
     * @param  Collection<int, Classroom>  $classrooms
     */
    private function seedTeachers(Collection $classrooms): void
    {
        $teachers = [
            ['Lina Haddad', 'Mathematics'],
            ['Omar Nasser', 'Arabic Language'],
            ['Maya Saleh', 'English Language'],
            ['Sami Mansour', 'Science'],
            ['Rana Khalil', 'Social Studies'],
            ['Fadi Rahman', 'Physics'],
            ['Nour Ibrahim', 'Chemistry'],
            ['Hala Darwish', 'Biology'],
            ['Karim Zaid', 'Computer Science'],
            ['Sara Youssef', 'Art Education'],
            ['Tarek Jamal', 'Physical Education'],
            ['Dina Faris', 'Music'],
            ['Alaa Karam', 'Islamic Education'],
            ['Reem Barakat', 'French Language'],
            ['Majd Salem', 'Geography'],
            ['Yara Hassan', 'History'],
            ['Nabil Omar', 'Economics'],
            ['Mona Qasem', 'Counseling'],
            ['Bassel Hamwi', 'Mathematics'],
            ['Nadine Shami', 'English Language'],
            ['Khaled Ammar', 'Science'],
            ['Rima Saad', 'Arabic Language'],
            ['Ziad Najjar', 'Computer Science'],
            ['Leen Sabbagh', 'Art Education'],
            ['Hassan Murad', 'Physical Education'],
            ['Mariam Diab', 'Biology'],
            ['Adel Khatib', 'Physics'],
            ['Sana Abbas', 'Chemistry'],
            ['Tala Masri', 'Social Studies'],
            ['Wael Azzam', 'Mathematics'],
            ['Ghada Nouri', 'English Language'],
            ['Amer Shaheen', 'History'],
            ['Layla Hariri', 'Arabic Language'],
            ['Rami Darzi', 'Geography'],
            ['Nisreen Zaki', 'Science'],
            ['Joud Malek', 'Computer Science'],
        ];

        foreach ($teachers as $index => [$name, $specialization]) {
            Teacher::query()->updateOrCreate(
                ['email' => $this->emailFromName($name, 'teacher')],
                [
                    'name' => $name,
                    'phone' => $this->phoneNumber(940000000, $index),
                    'specialization' => $specialization,
                    'classroom_id' => $classrooms[$index % $classrooms->count()]->id,
                ]
            );
        }
    }

    /**
     * @param  Collection<int, Classroom>  $classrooms
     */
    private function seedStudents(Collection $classrooms): void
    {
        $firstNames = [
            'Adam',
            'Aisha',
            'Ali',
            'Amal',
            'Anas',
            'Aya',
            'Bana',
            'Bashar',
            'Dana',
            'Dima',
            'Elias',
            'Farah',
            'Firas',
            'Hana',
            'Jana',
            'Joud',
            'Karim',
            'Lana',
            'Leen',
            'Malak',
            'Mira',
            'Naya',
            'Nour',
            'Omar',
            'Rama',
            'Rayan',
            'Rima',
            'Samer',
            'Sara',
            'Tala',
            'Tamer',
            'Yara',
            'Yazan',
            'Zain',
        ];

        $lastNames = [
            'Abbas',
            'Agha',
            'Ammar',
            'Barakat',
            'Darwish',
            'Faris',
            'Haddad',
            'Hamwi',
            'Hariri',
            'Hassan',
            'Ibrahim',
            'Jamal',
            'Karam',
            'Khalil',
            'Khatib',
            'Malek',
            'Mansour',
            'Masri',
            'Murad',
            'Najjar',
            'Nasser',
            'Nouri',
            'Qasem',
            'Rahman',
            'Saad',
            'Saleh',
            'Salem',
            'Shami',
            'Shaheen',
            'Youssef',
            'Zaid',
            'Zaki',
        ];

        $studentNumber = 1;

        foreach ($classrooms as $classroomIndex => $classroom) {
            for ($seat = 1; $seat <= 18; $seat++) {
                $firstName = $firstNames[($studentNumber + $seat) % count($firstNames)];
                $lastName = $lastNames[($studentNumber + $classroomIndex) % count($lastNames)];
                $name = "{$firstName} {$lastName}";

                Student::query()->updateOrCreate(
                    ['email' => sprintf('student%03d@example.com', $studentNumber)],
                    [
                        'name' => $name,
                        'birth_date' => now()
                            ->subYears(6 + intdiv($classroomIndex, 2))
                            ->subDays(($seat * 17) % 330)
                            ->toDateString(),
                        'phone' => $this->phoneNumber(930000000, $studentNumber),
                        'classroom_id' => $classroom->id,
                    ]
                );

                $studentNumber++;
            }
        }
    }

    private function emailFromName(string $name, string $prefix): string
    {
        $slug = str($name)
            ->lower()
            ->replace(' ', '.')
            ->toString();

        return "{$prefix}.{$slug}@school.test";
    }

    private function phoneNumber(int $base, int $offset): string
    {
        return '09'.substr((string) ($base + $offset), -8);
    }
}
