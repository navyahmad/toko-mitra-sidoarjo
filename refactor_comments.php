<?php

$dir = __DIR__;

function cleanCommentText($text) {
    // Trim spaces
    $text = trim($text);
    // Remove decorative borders, numbers, etc. at the start
    $text = preg_replace('/^[-=*#\s0-9\.]+/', '', $text);
    // Remove decorative borders at the end
    $text = preg_replace('/[-=*#\s]+$/', '', $text);
    
    // Custom verb replacements for noun phrases
    $replacements = [
        '/^tampilkan form/i' => 'Form',
        '/^tampilkan/i' => 'Halaman',
        '/^menyimpan data/i' => 'Simpan data',
        '/^menyimpan/i' => 'Simpan',
        '/^mengambil data/i' => 'Data',
        '/^menampilkan/i' => 'Halaman',
        '/^proses simpan/i' => 'Proses simpan',
    ];
    foreach ($replacements as $pattern => $replacement) {
        $text = preg_replace($pattern, $replacement, $text);
    }
    
    // Capitalize first letter, lower rest
    $text = mb_strtolower(trim($text));
    $text = ucfirst($text);
    
    return $text;
}

// 1. BLADE FILES
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . '/resources/views'));
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php' && strpos($file->getFilename(), '.blade.php') !== false) {
        $content = file_get_contents($file->getPathname());
        $originalContent = $content;
        
        // Convert <!-- --> to {{-- --}}
        $content = preg_replace_callback('/<!--(.*?)-->/s', function($matches) {
            $inner = cleanCommentText($matches[1]);
            if (empty($inner)) return '';
            return '{{-- ' . $inner . ' --}}';
        }, $content);
        
        // Clean existing {{-- --}}
        $content = preg_replace_callback('/\{\{--(.*?)--\}\}/s', function($matches) {
            // Ignore if it looks like a large block of commented out HTML/PHP code
            if (strpos($matches[1], '<') !== false || strpos($matches[1], 'div') !== false || strpos($matches[1], 'class=') !== false) {
                return $matches[0]; 
            }
            $inner = cleanCommentText($matches[1]);
            if (empty($inner)) return '';
            return '{{-- ' . $inner . ' --}}';
        }, $content);
        
        if ($content !== $originalContent) {
            file_put_contents($file->getPathname(), $content);
        }
    }
}

// 2. CONTROLLERS
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . '/app/Http/Controllers'));
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $originalContent = $content;
        
        // Replace // Comments
        // Only target lines that start with optional whitespace and // followed by text
        // Ensure we don't break URL strings like http://
        $content = preg_replace_callback('/^(\s*)\/\/ (.*)$/m', function($matches) {
            $indent = $matches[1];
            $inner = $matches[2];
            
            // Ignore if it's commented code or empty
            if (empty(trim($inner)) || strpos($inner, '$') !== false || strpos($inner, ';') !== false || strpos($inner, '{') !== false) {
                return $matches[0];
            }
            
            $cleaned = cleanCommentText($inner);
            if (empty($cleaned)) return '';
            return $indent . '// ' . $cleaned;
        }, $content);
        
        if ($content !== $originalContent) {
            file_put_contents($file->getPathname(), $content);
        }
    }
}

// 3. MODELS
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . '/app/Models'));
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $originalContent = $content;
        
        // Replace // Comments
        $content = preg_replace_callback('/^(\s*)\/\/ (.*)$/m', function($matches) {
            $indent = $matches[1];
            $inner = $matches[2];
            
            // Ignore if it's commented code or empty
            if (empty(trim($inner)) || strpos($inner, '$') !== false || strpos($inner, ';') !== false || strpos($inner, '{') !== false) {
                return $matches[0];
            }
            
            $cleaned = cleanCommentText($inner);
            if (empty($cleaned)) return '';
            return $indent . '// ' . $cleaned;
        }, $content);
        
        if ($content !== $originalContent) {
            file_put_contents($file->getPathname(), $content);
        }
    }
}

echo "Done.";
