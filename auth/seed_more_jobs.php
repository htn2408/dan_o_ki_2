<?php
require_once __DIR__ . "/db.php";

// Helper arrays
$levels = ['intern','junior','mid','senior','lead'];
$types = ['full-time','part-time','internship','contract'];
$locations = ['Remote', 'New York, USA', 'San Francisco, USA', 'London, UK', 'Berlin, DE', 'Hanoi, VN', 'Ho Chi Minh City, VN'];

$companies = $database->select('companies', ['id']);
$categories = $database->select('categories', ['id','name']);
if (!$companies || !$categories) {
    echo "Please run seed_data.php first to create companies and categories.\n";
    exit(1);
}

function rand_pick($arr) { return $arr[array_rand($arr)]; }

for ($i = 1; $i <= 50; $i++) {
    $companyId = rand_pick($companies)['id'];
    $cat = rand_pick($categories);
    $categoryId = $cat['id'];
    $catName = $cat['name'];
    $level = rand_pick($levels);
    $type = rand_pick($types);
    $isRemote = (rand(0,1) === 1) ? 1 : 0;
    $location = $isRemote ? 'Remote' : rand_pick($locations);
    $salaryMin = rand(800, 2500);
    $salaryMax = $salaryMin + rand(200, 1500);
    $title = $catName . ' ' . ucfirst($level) . ' #' . $i;
    $desc = 'Auto-generated job: working on ' . $catName . ' tasks. Responsibilities include collaboration, implementation, and documentation.';
    $skills = 'Teamwork,Communication,Problem Solving';
    $perks = 'Health Insurance,Flexible Hours';
    $deadline = date('Y-m-d', strtotime('+' . rand(15, 90) . ' days'));

    $database->insert('jobs', [
        'title' => $title,
        'description' => $desc,
        'company_id' => $companyId,
        'category_id' => $categoryId,
        'location' => $location,
        'salary_min' => $salaryMin,
        'salary_max' => $salaryMax,
        'experience_level' => $level,
        'job_type' => $type,
        'is_remote' => $isRemote,
        'skills' => $skills,
        'perks' => $perks,
        'deadline' => $deadline
    ]);
}

echo "Inserted 50 jobs.\n";
?>


