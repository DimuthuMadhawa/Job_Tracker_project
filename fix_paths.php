<?php
/**
 * AUTOMATIC PATH FIXER
 * This script updates all require/include paths after folder reorganization
 */

echo "🔧 FIXING PATHS IN REORGANIZED FILES...\n\n";

// Define path mappings for each folder
$pathMappings = [
    'public' => [
        'oldPaths' => [
            "require_once 'config/db.php'",
            "require_once 'includes/header.php'",
            "require_once 'includes/footer.php'",
            "require_once 'includes/auth.php'",
            "header('Location: admin_dashboard.php')",
            "header('Location: user_dashboard.php')",
            "header('Location: home.php')",
            "header('Location: login.php')",
            'href="css/style.css"',
        ],
        'newPaths' => [
            "require_once '../config/db.php'",
            "require_once '../includes/header.php'",
            "require_once '../includes/footer.php'",
            "require_once '../includes/auth.php'",
            "header('Location: ../admin_pages/admin_dashboard.php')",
            "header('Location: ../user/user_dashboard.php')",
            "header('Location: home.php')",
            "header('Location: login.php')",
            'href="../css/style.css"',
        ],
        'files' => ['index.php', 'home.php', 'login.php', 'register.php', 'logout.php']
    ],
    'user' => [
        'oldPaths' => [
            "require_once 'config/db.php'",
            "require_once 'includes/header.php'",
            "require_once 'includes/footer.php'",
            "require_once 'includes/auth.php'",
            "header('Location: login.php')",
            "header('Location: user_dashboard.php')",
            "header('Location: view_application.php')",
            "header('Location: apply_job.php')",
            'href="css/style.css"',
        ],
        'newPaths' => [
            "require_once '../config/db.php'",
            "require_once '../includes/header.php'",
            "require_once '../includes/footer.php'",
            "require_once '../includes/auth.php'",
            "header('Location: ../public/login.php')",
            "header('Location: user_dashboard.php')",
            "header('Location: view_application.php')",
            "header('Location: apply_job.php')",
            'href="../css/style.css"',
        ],
        'files' => [
            'user_dashboard.php', 'apply_job.php', 'view_application.php', 
            'edit_application.php', 'delete_application.php', 'view_job.php',
            'job_details.php', 'analytics.php', 'export_csv.php', 'export_pdf.php'
        ]
    ],
    'admin_pages' => [
        'oldPaths' => [
            "require_once 'config/db.php'",
            "require_once 'includes/header.php'",
            "require_once 'includes/footer.php'",
            "require_once 'includes/auth.php'",
            "header('Location: login.php')",
            "header('Location: admin_dashboard.php')",
            "header('Location: admin_manage_jobs.php')",
            "header('Location: admin_users.php')",
            'href="css/style.css"',
        ],
        'newPaths' => [
            "require_once '../config/db.php'",
            "require_once '../includes/header.php'",
            "require_once '../includes/footer.php'",
            "require_once '../includes/auth.php'",
            "header('Location: ../public/login.php')",
            "header('Location: admin_dashboard.php')",
            "header('Location: admin_manage_jobs.php')",
            "header('Location: admin_users.php')",
            'href="../css/style.css"',
        ],
        'files' => [
            'admin_dashboard.php', 'admin_add_job.php', 'admin_edit_job.php',
            'admin_manage_jobs.php', 'admin_manage_applications.php', 
            'admin_view_application.php', 'admin_users.php', 
            'admin_user_details.php', 'admin_analytics.php'
        ]
    ]
];

$totalFixed = 0;
$filesProcessed = 0;

// Process each folder
foreach ($pathMappings as $folder => $mapping) {
    echo "📁 Processing folder: $folder/\n";
    
    foreach ($mapping['files'] as $file) {
        $filePath = __DIR__ . "/$folder/$file";
        
        if (!file_exists($filePath)) {
            echo "   ⚠️  File not found: $file\n";
            continue;
        }
        
        $content = file_get_contents($filePath);
        $originalContent = $content;
        $fileChanges = 0;
        
        // Replace each old path with new path
        foreach ($mapping['oldPaths'] as $index => $oldPath) {
            $newPath = $mapping['newPaths'][$index];
            $count = 0;
            $content = str_replace($oldPath, $newPath, $content, $count);
            $fileChanges += $count;
        }
        
        // Save if changes were made
        if ($content !== $originalContent) {
            file_put_contents($filePath, $content);
            echo "   ✅ Fixed: $file ($fileChanges changes)\n";
            $totalFixed += $fileChanges;
            $filesProcessed++;
        } else {
            echo "   ℹ️  No changes: $file\n";
        }
    }
    
    echo "\n";
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✨ PATH FIXING COMPLETE!\n";
echo "📊 Files processed: $filesProcessed\n";
echo "🔧 Total replacements: $totalFixed\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
echo "🌐 You can now access the website at:\n";
echo "   http://localhost/projects/job%%20tracker/public/index.php\n\n";
echo "🗑️  You can delete this script after verification.\n";
?>
