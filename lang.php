<?php
$languages = [
    'en' => [
        'dashboard' => 'Dashboard',
        'submit_paper' => 'Submit Paper',
        'my_certs' => 'My Certificates',
        'profile' => 'My Profile',
        'logout' => 'Logout',
        'namaste' => 'Namaste',
        'total_sub' => 'Total Submissions',
        'approved' => 'Approved Papers',
        'pending' => 'Pending Review',
        'recent' => 'My Recent Submissions',
        'title' => 'Paper Title',
        'category' => 'Category',
        'status' => 'Status',
        'action' => 'Actions'
    ],
    'hi' => [
        'dashboard' => 'डैशबोर्ड',
        'submit_paper' => 'शोध पत्र जमा करें',
        'my_certs' => 'मेरे प्रमाणपत्र',
        'profile' => 'मेरी प्रोफाइल',
        'logout' => 'लॉगआउट',
        'namaste' => 'नमस्ते',
        'total_sub' => 'कुल सबमिशन',
        'approved' => 'स्वीकृत पत्र',
        'pending' => 'लंबित समीक्षा',
        'recent' => 'मेरे हाल के सबमिशन',
        'title' => 'लेख का शीर्षक',
        'category' => 'श्रेणी',
        'status' => 'स्थिति',
        'action' => 'कार्रवाई'
    ],
    'sa' => [
        'dashboard' => 'फलकम् (Dashboard)',
        'submit_paper' => 'शोधपत्रं प्रस्तौतु',
        'my_certs' => 'मम प्रमाणपत्राणि',
        'profile' => 'मम विवरणम्',
        'logout' => 'निर्गमनम्',
        'namaste' => 'नमो नमः',
        'total_sub' => 'कुल-प्रस्तुतयः',
        'approved' => 'स्वीकृत-पत्राणि',
        'pending' => 'प्रतीक्षायाम्',
        'recent' => 'मम नूतन-प्रस्तुतयः',
        'title' => 'शोध-शीर्षकम्',
        'category' => 'वर्गः',
        'status' => 'स्थितिः',
        'action' => 'प्रक्रिया'
    ]
];

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$current_lang = $_SESSION['lang'] ?? 'en';
$text = $languages[$current_lang];
?>