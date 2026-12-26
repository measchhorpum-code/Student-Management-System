<?php

namespace Database\Seeders;

final class KhmerDemoData
{
    private const STUDENTS = [
        ['first_name' => 'ដារ៉ា', 'last_name' => 'សុខ', 'place_of_birth' => 'ភ្នំពេញ'],
        ['first_name' => 'វិសាល', 'last_name' => 'ចាន់', 'place_of_birth' => 'សៀមរាប'],
        ['first_name' => 'សុភា', 'last_name' => 'ម៉ៅ', 'place_of_birth' => 'បាត់ដំបង'],
        ['first_name' => 'ចន្ទ្រា', 'last_name' => 'ពៅ', 'place_of_birth' => 'កំពង់ចាម'],
        ['first_name' => 'ស្រីនាង', 'last_name' => 'កែវ', 'place_of_birth' => 'កណ្តាល'],
        ['first_name' => 'សុវណ្ណ', 'last_name' => 'ឈុន', 'place_of_birth' => 'តាកែវ'],
        ['first_name' => 'រតនា', 'last_name' => 'វ៉ាន់', 'place_of_birth' => 'កំពង់ឆ្នាំង'],
        ['first_name' => 'មាលា', 'last_name' => 'លី', 'place_of_birth' => 'ព្រៃវែង'],
        ['first_name' => 'វិរៈ', 'last_name' => 'សាន', 'place_of_birth' => 'កំពង់ធំ'],
        ['first_name' => 'សុជាតា', 'last_name' => 'ឡុង', 'place_of_birth' => 'កំពត'],
        ['first_name' => 'កក្កដា', 'last_name' => 'អ៊ឹម', 'place_of_birth' => 'កំពង់ស្ពឺ'],
        ['first_name' => 'សុភាព', 'last_name' => 'ឌី', 'place_of_birth' => 'ក្រចេះ'],
        ['first_name' => 'ស្រីពៅ', 'last_name' => 'ប៊ុន', 'place_of_birth' => 'ពោធិ៍សាត់'],
        ['first_name' => 'វណ្ណា', 'last_name' => 'ឆាយ', 'place_of_birth' => 'បន្ទាយមានជ័យ'],
        ['first_name' => 'រស្មី', 'last_name' => 'យ៉ែម', 'place_of_birth' => 'ព្រះវិហារ'],
        ['first_name' => 'សុខា', 'last_name' => 'ថន', 'place_of_birth' => 'ស្ទឹងត្រែង'],
        ['first_name' => 'បូរី', 'last_name' => 'គង់', 'place_of_birth' => 'រតនគិរី'],
        ['first_name' => 'ស្រីមុំ', 'last_name' => 'ប៉ែន', 'place_of_birth' => 'មណ្ឌលគិរី'],
        ['first_name' => 'វិចិត្រ', 'last_name' => 'ឈឿន', 'place_of_birth' => 'កោះកុង'],
        ['first_name' => 'ចរិយា', 'last_name' => 'ហេង', 'place_of_birth' => 'ព្រះសីហនុ'],
        ['first_name' => 'មុនី', 'last_name' => 'សេង', 'place_of_birth' => 'ឧត្តរមានជ័យ'],
        ['first_name' => 'កុសល', 'last_name' => 'ឆេង', 'place_of_birth' => 'កែប'],
        ['first_name' => 'សុវណ្ណារ៉ា', 'last_name' => 'សុខ', 'place_of_birth' => 'ប៉ៃលិន'],
        ['first_name' => 'ទេព', 'last_name' => 'ជា', 'place_of_birth' => 'កំពង់ចាម'],
        ['first_name' => 'ពិសី', 'last_name' => 'ជា', 'place_of_birth' => 'ភ្នំពេញ'],
        ['first_name' => 'មករា', 'last_name' => 'កែវ', 'place_of_birth' => 'សៀមរាប'],
        ['first_name' => 'សុភ័ក្រ', 'last_name' => 'លឹម', 'place_of_birth' => 'តាកែវ'],
        ['first_name' => 'ចន្ធូ', 'last_name' => 'យុន', 'place_of_birth' => 'កណ្តាល'],
        ['first_name' => 'បញ្ញា', 'last_name' => 'អ៊ុក', 'place_of_birth' => 'បាត់ដំបង'],
        ['first_name' => 'សុម៉ាលី', 'last_name' => 'ចិត្រ', 'place_of_birth' => 'កំពត'],
    ];

    private const PARENTS = [
        'ចាន់ សុវណ្ណា', 'សុខ វិសាល', 'ម៉ៅ សុភា', 'ពៅ ចន្ទ្រា', 'កែវ ស្រីនាង',
        'ឈុន សុវណ្ណ', 'វ៉ាន់ រតនា', 'លី មាលា', 'សាន វិរៈ', 'ឡុង សុជាតា',
        'អ៊ឹម កក្កដា', 'ឌី សុភាព', 'ប៊ុន ស្រីពៅ', 'ឆាយ វណ្ណា', 'យ៉ែម រស្មី',
        'ថន សុខា', 'គង់ បូរី', 'ប៉ែន ស្រីមុំ', 'ឈឿន វិចិត្រ', 'ហេង ចរិយា',
        'សេង មុនី', 'ឆេង កុសល', 'សុខ សុវណ្ណារ៉ា', 'ជា ទេព', 'ជា ពិសី',
        'កែវ មករា', 'លឹម សុភ័ក្រ', 'យុន ចន្ធូ', 'អ៊ុក បញ្ញា', 'ចិត្រ សុម៉ាលី',
    ];

    private const OCCUPATIONS = [
        'គ្រូបង្រៀន',
        'កសិករ',
        'បុគ្គលិកការិយាល័យ',
        'អ្នកលក់ដូរ',
        'គិលានុបដ្ឋាយិកា',
        'ជាងសំណង់',
        'អ្នកបើកបរ',
        'មន្ត្រីរាជការ',
        'ជាងកាត់ដេរ',
        'ម្ចាស់អាជីវកម្ម',
    ];

    private const CLASSES = [
        'DEMO-G7A' => ['name' => 'ថ្នាក់ទី៧ ក', 'grade_level' => '7', 'room_number' => 'បន្ទប់សាកល្បង ៧ក'],
        'DEMO-G7B' => ['name' => 'ថ្នាក់ទី៧ ខ', 'grade_level' => '7', 'room_number' => 'បន្ទប់សាកល្បង ៧ខ'],
        'DEMO-G8A' => ['name' => 'ថ្នាក់ទី៨ ក', 'grade_level' => '8', 'room_number' => 'បន្ទប់សាកល្បង ៨ក'],
    ];

    public static function student(int $number): array
    {
        return self::STUDENTS[$number - 1];
    }

    public static function parentName(int $number): string
    {
        return self::PARENTS[$number - 1];
    }

    public static function occupation(int $number): string
    {
        return self::OCCUPATIONS[($number - 1) % count(self::OCCUPATIONS)];
    }

    public static function address(int $number): string
    {
        $digits = ['0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤', '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩'];

        return 'អាសយដ្ឋានសាកល្បង លេខ '.strtr((string) $number, $digits).' រាជធានីភ្នំពេញ';
    }

    public static function classes(): array
    {
        return self::CLASSES;
    }

    public static function feeCategoryName(): string
    {
        return 'ថ្លៃសិក្សាគំរូ ២០២៦-២០២៧';
    }

    public static function feeCategoryDescription(): string
    {
        return 'ប្រភេទថ្លៃសិក្សាសម្រាប់ទិន្នន័យសាកល្បង';
    }
}
