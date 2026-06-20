<?php
require_once __DIR__ . "/db.php";

// Seed roles already handled by ENUM default

// Seed categories
$categories = [
    'IT & Software', 'Marketing', 'Finance', 'Healthcare', 'Government & Public Sector'
];
foreach ($categories as $cat) {
    $database->insert('categories', [ 'name' => $cat ]);
}

// Seed companies
$companyIds = [];
$companies = [
    ['Acme Tech', 'San Francisco, USA', 'https://acmetech.example.com'],
    ['Blue Marketing', 'New York, USA', 'https://bluemkt.example.com'],
    ['FinPro', 'London, UK', 'https://finpro.example.com'],
];
foreach ($companies as $c) {
    $database->insert('companies', [
        'name' => $c[0],
        'location' => $c[1],
        'website' => $c[2]
    ]);
    $companyIds[] = $database->id();
}

// Map category names to IDs
$catRows = $database->select('categories', ['id', 'name']);
$catMap = [];
foreach ($catRows as $row) {
    $catMap[$row['name']] = $row['id'];
}

// Seed jobs
$jobs = [
    [
        'title' => 'Frontend Developer',
        'desc' => 'Build responsive UIs with HTML, CSS, JavaScript, React.',
        'company_index' => 0,
        'category' => 'IT & Software',
        'location' => 'Remote',
        'salary_min' => 1200,
        'salary_max' => 1800,
        'level' => 'junior',
        'type' => 'full-time',
        'remote' => 1,
        'skills' => 'HTML,CSS,JavaScript,React',
        'perks' => 'Health Insurance, Remote Stipend',
        'deadline' => date('Y-m-d', strtotime('+30 days'))
    ],
    [
        'title' => 'Digital Marketing Specialist',
        'desc' => 'Plan and execute campaigns across social and search.',
        'company_index' => 1,
        'category' => 'Marketing',
        'location' => 'New York, USA',
        'salary_min' => 1000,
        'salary_max' => 1600,
        'level' => 'mid',
        'type' => 'full-time',
        'remote' => 0,
        'skills' => 'SEO,SEM,Analytics,Content',
        'perks' => 'Gym membership, Bonus',
        'deadline' => date('Y-m-d', strtotime('+45 days'))
    ],
    [
        'title' => 'Financial Analyst',
        'desc' => 'Forecasting, financial modeling, reporting for stakeholders.',
        'company_index' => 2,
        'category' => 'Finance',
        'location' => 'London, UK',
        'salary_min' => 1500,
        'salary_max' => 2300,
        'level' => 'senior',
        'type' => 'contract',
        'remote' => 0,
        'skills' => 'Excel,PowerBI,Modeling,GAAP/IFRS',
        'perks' => 'Flexible hours',
        'deadline' => date('Y-m-d', strtotime('+20 days'))
    ]
];

foreach ($jobs as $j) {
    $database->insert('jobs', [
        'title' => $j['title'],
        'description' => $j['desc'],
        'company_id' => $companyIds[$j['company_index']],
        'category_id' => $catMap[$j['category']],
        'location' => $j['location'],
        'salary_min' => $j['salary_min'],
        'salary_max' => $j['salary_max'],
        'experience_level' => $j['level'],
        'job_type' => $j['type'],
        'is_remote' => $j['remote'],
        'skills' => $j['skills'],
        'perks' => $j['perks'],
        'deadline' => $j['deadline']
    ]);
}

echo "Seeded categories, companies, and jobs.\n";
?>


