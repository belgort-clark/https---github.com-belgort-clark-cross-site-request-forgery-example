<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CSRF Example</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="bg-body-secondary border-bottom py-4 position-relative">
        <div class="container text-center">
            <button class="btn btn-dark position-absolute top-0 end-0 m-3" onclick="toggleTheme()" aria-label="Toggle dark mode">
                <span class="theme-icon">Dark</span>
            </button>
            <h1 class="display-4 fw-bold mb-2">Cross-Site Request Forgery (CSRF)<br>Protection Example</h1>
            <p class="text-muted fs-5">As we started to learn about on Monday with sessions and CSRF</p>
        </div>
    </header>