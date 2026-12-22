<?php
/**
 * Technical Skills Configuration
 * 
 * Organized by domains: Frontend, Backend, Data & AI, and Developer Tools.
 * Does not make unrealistic percentage claims. Focuses on practical capabilities.
 */

return [
    'frontend' => [
        'category' => 'Frontend Development',
        'icon'     => 'fa-solid fa-code',
        'summary'  => 'Building responsive, accessible, and high-performance interfaces.',
        'skills'   => [
            [
                'name'  => 'HTML5',
                'badge' => 'Core',
                'level' => 'Proficient',
                'icon'  => 'fa-brands fa-html5',
                'desc'  => 'Semantic markup, accessibility (a11y), and SEO-friendly document structuring.'
            ],
            [
                'name'  => 'CSS3',
                'badge' => 'Design',
                'level' => 'Proficient',
                'icon'  => 'fa-brands fa-css3-alt',
                'desc'  => 'Modern Flexbox, CSS Grid, custom properties, animations, and responsive styling.'
            ],
            [
                'name'  => 'JavaScript',
                'badge' => 'Scripting',
                'level' => 'Intermediate',
                'icon'  => 'fa-brands fa-js',
                'desc'  => 'DOM manipulation, modern ES6+ features, asynchronous fetch API, and interactive UI logic.'
            ],
            [
                'name'  => 'Bootstrap 5',
                'badge' => 'Framework',
                'level' => 'Proficient',
                'icon'  => 'fa-brands fa-bootstrap',
                'desc'  => 'Rapid prototyping, utility-first components, and mobile-first responsive grids.'
            ],
            [
                'name'  => 'Responsive Web Design',
                'badge' => 'Practice',
                'level' => 'Proficient',
                'icon'  => 'fa-solid fa-mobile-screen-button',
                'desc'  => 'Cross-browser compatibility, fluid typography, and mobile-friendly layouts.'
            ]
        ]
    ],

    'backend' => [
        'category' => 'Backend & Databases',
        'icon'     => 'fa-solid fa-server',
        'summary'  => 'Developing server-side application logic and structured relational data stores.',
        'skills'   => [
            [
                'name'  => 'PHP',
                'badge' => 'Language',
                'level' => 'Intermediate',
                'icon'  => 'fa-brands fa-php',
                'desc'  => 'Server-side rendering, session management, secure input handling, and OOP foundations.'
            ],
            [
                'name'  => 'MySQL',
                'badge' => 'Database',
                'level' => 'Intermediate',
                'icon'  => 'fa-solid fa-database',
                'desc'  => 'Relational schema design, normalization, indexing, and prepared PDO queries.'
            ],
            [
                'name'  => 'CodeIgniter 4',
                'badge' => 'MVC Framework',
                'level' => 'Working Knowledge',
                'icon'  => 'fa-solid fa-fire',
                'desc'  => 'MVC application structure, RESTful routing, migrations, and database modeling.'
            ]
        ]
    ],

    'data_ai' => [
        'category' => 'Data & Artificial Intelligence',
        'icon'     => 'fa-solid fa-brain',
        'summary'  => 'Extracting insights, mining text patterns, and applying classification algorithms.',
        'skills'   => [
            [
                'name'  => 'Python',
                'badge' => 'Language',
                'level' => 'Intermediate',
                'icon'  => 'fa-brands fa-python',
                'desc'  => 'Data processing, scripting, scientific packages, and algorithmic experimentation.'
            ],
            [
                'name'  => 'Data Analysis',
                'badge' => 'Methodology',
                'level' => 'Intermediate',
                'icon'  => 'fa-solid fa-chart-line',
                'desc'  => 'Exploratory data analysis, dataset cleaning, feature scaling, and metric interpretation.'
            ],
            [
                'name'  => 'Machine Learning Fundamentals',
                'badge' => 'Theory & Practice',
                'level' => 'Academic / Practical',
                'icon'  => 'fa-solid fa-network-wired',
                'desc'  => 'Supervised learning workflows, training/test splits, precision, recall, and F1 scores.'
            ],
            [
                'name'  => 'Decision Tree',
                'badge' => 'Algorithm',
                'level' => 'Applied',
                'icon'  => 'fa-solid fa-diagram-project',
                'desc'  => 'Entropy and Information Gain calculation, decision boundary pruning, and rule extraction.'
            ],
            [
                'name'  => 'TF-IDF',
                'badge' => 'NLP Feature Extraction',
                'level' => 'Applied',
                'icon'  => 'fa-solid fa-font',
                'desc'  => 'Term frequency-inverse document frequency matrix construction for textual datasets.'
            ],
            [
                'name'  => 'Naive Bayes',
                'badge' => 'Classifier',
                'level' => 'Applied',
                'icon'  => 'fa-solid fa-calculator',
                'desc'  => 'Probabilistic text classification, Bayesian inference, and sentiment scoring.'
            ]
        ]
    ],

    'tools' => [
        'category' => 'Developer Tools & Workflows',
        'icon'     => 'fa-solid fa-toolbox',
        'summary'  => 'Modern version control, development environments, and productivity suites.',
        'skills'   => [
            [
                'name'  => 'Git & GitHub',
                'badge' => 'Version Control',
                'level' => 'Proficient',
                'icon'  => 'fa-brands fa-github',
                'desc'  => 'Repository management, branching, commit discipline, and collaborative workflows.'
            ],
            [
                'name'  => 'Visual Studio Code',
                'badge' => 'Editor',
                'level' => 'Daily Driver',
                'icon'  => 'fa-solid fa-laptop-code',
                'desc'  => 'Extensions ecosystem, debugging, snippet optimization, and integrated terminal.'
            ],
            [
                'name'  => 'Figma',
                'badge' => 'UI Design',
                'level' => 'Working Knowledge',
                'icon'  => 'fa-brands fa-figma',
                'desc'  => 'Wireframing, UI layout prototyping, color systems, and developer asset handoff.'
            ],
            [
                'name'  => 'Microsoft Excel',
                'badge' => 'Data Tool',
                'level' => 'Intermediate',
                'icon'  => 'fa-solid fa-table',
                'desc'  => 'Data exploration, pivot tables, spreadsheet formulas, and CSV preparation for models.'
            ],
            [
                'name'  => 'AI Prompt Engineering',
                'badge' => 'Productivity',
                'level' => 'Practitioner',
                'icon'  => 'fa-solid fa-wand-magic-sparkles',
                'desc'  => 'Accelerating development, code refactoring, test case generation, and technical exploration.'
            ]
        ]
    ]
];
