<?php

$pageDir = __DIR__ . '/src/pages';
$distDir = __DIR__ . '/dist';

$directory = new RecursiveDirectoryIterator($pageDir, FilesystemIterator::SKIP_DOTS);
$iterator  = new RecursiveIteratorIterator($directory);

foreach ($iterator as $file) {
    if ($file->getExtension() !== 'php') {
        continue;
    }

    $relativePath = str_replace($pageDir, '', $file->getPathname());
    $filename = $file->getFilenam();

    // there is 2 method or way this ssg works by using dynamic routes(e.g., [slug].php)
    if (preg_match('/\[(.*?)\]/', $filename, $matches)) {
        $paramName = $matches[1];

        $module = include $file->getPathname();

        $routes = $module['paths']();

        foreach ($routes as $routeData) {
            $slugValue = $routeData[$paramName];

            // Swap [slug] with the actual value
            $dynamicRelPath = str_replace("$paramName", $slugValue, $relativePath);
            $distPath = $distDir . str_replace('.php', '.html', $dynamicRelPath);

            $targetDir = dirname($distPath);
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            // execute render function
            $htmlContent = $module['render']($routeData);
            file_put_contents($distPath, $htmlContent);

            echo "Built dynamic: " . str_replace('.php', '.html', ltrim($dynamicRelPath, '/')) . "\n";
        }
    } else {
        // Static routing

        $distPath = $distDir . str_replace('.php', '.html', $relativePath);

        $targetDir = dirname($distPath);
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        ob_start();
        include $file->getPathname();
        $htmlContent = ob_get_clean();

        file_put_contents($distPath, $htmlContent);

        echo "Built static: " . str_replace('.php' . '.html', ltrim($relativePath, '/')) . "\n";
    }
}
