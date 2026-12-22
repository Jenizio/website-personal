<?php
/**
 * Projects Data Configuration
 * 
 * Central registry of all portfolio projects.
 * Easily add, edit, or remove projects.
 */

return [
    'student-performance' => [
        'id'          => 'student-performance',
        'title'       => 'Student Performance Classification System',
        'subtitle'    => 'Educational Machine Learning & Analytics',
        'category'    => 'ml',
        'category_name' => 'Machine Learning & AI',
        'status'      => 'Prototype',
        'status_type' => 'prototype', // prototype, in-progress, completed
        'image'       => 'assets/images/projects/student-performance.jpg',
        'description' => 'A machine learning-based application designed to classify Digital Skills student performance using the Decision Tree algorithm.',
        'technologies'=> ['PHP', 'MySQL', 'CodeIgniter 4', 'Decision Tree', 'Data Analysis'],
        'features'    => [
            'Student data management and cohort profiling',
            'Automated dataset cleaning & preprocessing pipeline',
            'Model training, entropy calculation, and evaluation metrics',
            'Decision Tree classification for academic risk indicators',
            'Comprehensive graphical performance reports'
        ],
        'problem_statement' => 'Educators often identify struggling students only after midterm exams, leaving little time for remedial intervention. A predictive system provides proactive, data-informed guidance early in the semester.',
        'objectives'  => [
            'Build an algorithmic classification model to categorize student mastery levels (High, Average, At-Risk).',
            'Implement an intuitive web interface for teachers using CodeIgniter 4 and MySQL.',
            'Provide transparent decision paths so educators understand why a student is flagged.'
        ],
        'architecture' => 'Modular MVC architecture built on CodeIgniter 4 backend, connecting to MySQL for storing historical academic batches, with an algorithmic classification engine calculating information gain and pruning decision branches.',
        'challenges_solutions' => [
            'Challenge' => 'Handling missing student log entries and unbalanced score distributions.',
            'Solution'  => 'Implemented data imputation routines and balanced tree split criteria to preserve classification reliability.'
        ],
        'github_url'  => 'https://github.com', // Replace with actual repository URL when available
        'demo_url'    => null, // Set to null or URL
        'featured'    => true
    ],
    
    'sentiment-analysis' => [
        'id'          => 'sentiment-analysis',
        'title'       => 'Sentiment Analysis System',
        'subtitle'    => 'Natural Language Processing & Text Mining',
        'category'    => 'data',
        'category_name' => 'Data Analysis & NLP',
        'status'      => 'Completed',
        'status_type' => 'completed',
        'image'       => 'assets/images/projects/sentiment-analysis.jpg',
        'description' => 'A text classification application that analyzes sentiment using TF-IDF for feature extraction and Naive Bayes for classification.',
        'technologies'=> ['Python', 'Flask', 'MySQL', 'TF-IDF', 'Naive Bayes'],
        'features'    => [
            'Text preprocessing (tokenization, stopword removal, stemming)',
            'TF-IDF feature extraction vectorizer',
            'Multinomial Naive Bayes sentiment classification',
            'Real-time prediction confidence scoring',
            'Interactive sentiment distribution charts and summaries'
        ],
        'problem_statement' => 'Analyzing hundreds of unstructured customer comments and product reviews manually is slow and prone to subjective bias.',
        'objectives'  => [
            'Transform unstructured textual input into quantified numerical feature vectors.',
            'Train a Naive Bayes classifier on labeled corpora to achieve accurate polarity detection.',
            'Present real-time visual sentiment distributions for decision-makers via a web interface.'
        ],
        'architecture' => 'Python Flask microservice communicating with MySQL database, preprocessing text through an NLP pipeline, computing term frequency-inverse document frequency matrices, and classifying input in real-time.',
        'challenges_solutions' => [
            'Challenge' => 'Sparsity in vocabulary matrices when processing short informal reviews.',
            'Solution'  => 'Optimized n-gram tokenization and applied Laplace smoothing to prevent zero-probability errors in the Naive Bayes engine.'
        ],
        'github_url'  => 'https://github.com',
        'demo_url'    => null,
        'featured'    => true
    ],

    'ecommerce-website' => [
        'id'          => 'ecommerce-website',
        'title'       => 'E-Commerce Website',
        'subtitle'    => 'Full-Stack Digital Retail Platform',
        'category'    => 'web',
        'category_name' => 'Web Development',
        'status'      => 'In Progress',
        'status_type' => 'in-progress',
        'image'       => 'assets/images/projects/ecommerce-platform.jpg',
        'description' => 'A modern online shopping platform designed to provide a smooth shopping experience with product browsing, shopping cart functionality, and order management.',
        'technologies'=> ['PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'],
        'features'    => [
            'Dynamic product catalog with category and price filtering',
            'Interactive client-side shopping cart with real-time total calculation',
            'Secure customer authentication and profile management',
            'Order placement workflow with invoice generation',
            'Administrative dashboard for inventory and order management'
        ],
        'problem_statement' => 'Small retail businesses require cost-effective, fast, and secure digital storefronts that operate smoothly on mobile connections without heavy overhead.',
        'objectives'  => [
            'Create a responsive, mobile-first shopping interface with zero layout shift.',
            'Implement secure server-side session management for shopping carts and user checkout.',
            'Build a transactional backend using PHP and MySQL with prepared statements to protect inventory and order records.'
        ],
        'architecture' => 'Clean PHP architecture with modular controllers, relational MySQL database structure with foreign keys, and vanilla JavaScript handling dynamic cart updates and responsive UI interactions.',
        'challenges_solutions' => [
            'Challenge' => 'Preventing cart state desynchronization during simultaneous browser tabs.',
            'Solution'  => 'Synchronized session state with localStorage events and server validation at checkout.'
        ],
        'github_url'  => 'https://github.com',
        'demo_url'    => null,
        'featured'    => true
    ]
];
