<?php
/**
 * Experience, Education, and Activities Configuration
 * 
 * Timeline items and extracurricular activities.
 * Designed to be strictly honest, with editable placeholders for custom details.
 */

return [
    'education' => [
        [
            'degree'       => 'Bachelor of Computer Science',
            'institution'  => 'Dili Institute of Technology (DIT)',
            'location'     => 'Dili, Timor-Leste',
            'period'       => 'Present (Undergraduate)',
            'status'       => 'Active Student',
            'icon'         => 'fa-solid fa-graduation-cap',
            'summary'      => 'Pursuing in-depth academic study in computer systems, software engineering, relational databases, data structures, and algorithmic problem-solving.',
            'highlights'   => [
                'Core Coursework: Object-Oriented Programming, Database Systems, Web Application Development, Algorithms & Data Structures.',
                'Applied Research: Practical machine learning classification applications and Natural Language Processing experiments.',
                'Collaborative Projects: Team-based software modeling and full-stack web prototypes.'
            ]
        ]
    ],

    'experience' => [
        [
            'role'         => 'Trainee / Participant (Role details to be customized)',
            'organization' => 'Similie Academy',
            'location'     => 'Dili, Timor-Leste',
            'period'       => 'Details to be added',
            'icon'         => 'fa-solid fa-laptop-code',
            'type'         => 'Professional Development',
            'is_visible'   => true,
            'summary'      => 'Engaged in professional development and hands-on technological training to build industry-aligned digital competencies.',
            'responsibilities' => [
                'Participated in structured training modules focused on practical software and digital tools.',
                'Collaborated with peers to analyze technical problems and present project deliverables.',
                'Strengthened foundational development practices and agile team communication.'
            ],
            'note' => 'You can update your exact role, dates, and responsibilities in config/experience_data.php.'
        ],
        [
            'role'         => 'Technical Contributor / Trainee (Editable)',
            'organization' => 'Tam Electric',
            'location'     => 'Dili, Timor-Leste',
            'period'       => 'Details to be added',
            'icon'         => 'fa-solid fa-bolt',
            'type'         => 'Practical Experience',
            'is_visible'   => true, // Set to false if you prefer to hide this entry
            'summary'      => 'Gained practical operational experience in technical and professional workflows.',
            'responsibilities' => [
                'Applied disciplined troubleshooting and diagnostic techniques in practical work settings.',
                'Maintained accurate operational logs and adhered to safety and quality guidelines.',
                'Supported technical documentation and communication across teams.'
            ],
            'note' => 'Easily customize or toggle visibility in config/experience_data.php.'
        ]
    ],

    'activities' => [
        [
            'category'    => 'Academic Project Showcase',
            'title'       => 'Digital Skills ML Performance System',
            'date'        => 'Recent Academic Semester',
            'badge'       => 'Academic Defense',
            'icon'        => 'fa-solid fa-chart-pie',
            'description' => 'Designed and implemented a Decision Tree classifier prototype to analyze student learning performance metrics for Digital Skills cohorts.',
            'tags'        => ['Machine Learning', 'CodeIgniter', 'Research']
        ],
        [
            'category'    => 'Software Demonstration',
            'title'       => 'NLP Sentiment Analysis Pipeline',
            'date'        => 'Technical Demonstration',
            'badge'       => 'Demonstration',
            'icon'        => 'fa-solid fa-comments',
            'description' => 'Demonstrated an end-to-end Python and Flask pipeline for textual sentiment classification using TF-IDF feature extraction and Naive Bayes.',
            'tags'        => ['Python', 'NLP', 'Data Science']
        ],
        [
            'category'    => 'Technical Workshop',
            'title'       => 'Modern Web Engineering & Full-Stack Practices',
            'date'        => 'Continuous Learning',
            'badge'       => 'Self-Directed & Campus',
            'icon'        => 'fa-solid fa-code-branch',
            'description' => 'Actively participating in developer workshops, online technical courses, and collaborative coding labs focusing on modern web standards and database security.',
            'tags'        => ['Web Standards', 'Security', 'Git']
        ],
        [
            'category'    => 'Extracurricular & Competitions',
            'title'       => 'Hackathons & Developer Competitions (Placeholder)',
            'date'        => 'Editable Entry',
            'badge'       => 'Upcoming / Ready to Edit',
            'icon'        => 'fa-solid fa-trophy',
            'description' => 'Placeholder for upcoming developer competitions, coding contests, or campus exhibition awards. Update with your real achievements anytime.',
            'tags'        => ['Competition', 'Teamwork', 'Innovation']
        ]
    ]
];
