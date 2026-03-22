<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'SmartDocs - Quản lý tài liệu thông minh')</title>
    
    <!-- ============================================
         CLEAN SLATE LAYOUT - NO DEPENDENCIES
         Isolated from main site (no navbar/footer)
         ============================================ -->
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Base Guest Styles -->
    <style>
        /* ============================================
           GLOBAL RESET & BASE STYLES
           ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            /* Color Palette */
            --yale-blue: #003566;
            --dark-blue: #001d3d;
            --accent-gold: #ffc300;
            --text-light: #f8f9fa;
            --text-dark: #212529;
            --border-light: #dee2e6;
            
            /* Typography */
            --font-family: 'Plus Jakarta Sans', sans-serif;
            
            /* Spacing */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            
            /* Shadows */
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.16);
        }
        
        body {
            font-family: var(--font-family);
            background: #f8f9fa;
            overflow-x: hidden;
        }
        
        /* Remove default Bootstrap focus styles */
        .form-control:focus,
        .btn:focus {
            box-shadow: none;
        }
    </style>
    
    <!-- Page-specific Styles -->
    @stack('styles')
</head>
<body>
    <!-- ============================================
         MAIN CONTENT AREA
         No header, no footer - Pure isolation
         ============================================ -->
    <main>
        @yield('content')
    </main>
    
    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Page-specific Scripts -->
    @stack('scripts')
</body>
</html>