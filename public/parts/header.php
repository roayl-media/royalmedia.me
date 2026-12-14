<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= !empty($isServices) ? "Services | " : (!empty($isContact) ? "Contact | " : "") ?>Royal Media | Marketing Agency in Kuwait</title>
<meta name="description" content="Marketing consultation, digital marketing and branding services for small to midsize businesses in Kuwait and across the Arabian Gulf.">
<link rel="icon" href="/favicon.ico" sizes="16x16 32x32 48x48">
<link rel="icon" type="image/svg+xml" href="/favicon.svg" sizes="any">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="stylesheet" href="style.css?v=5">
</head>
<body id="home">
<header>
  <div class="bar">
    <a href="./"><img class="logo" src="assets/royal.svg" alt="Royal Media – Marketing Creativity"></a>
    <nav aria-label="Main">
      <a href="./"<?= empty($isServices) && empty($isContact) ? ' aria-current="page"' : '' ?>>Home</a>
      <a href="services.php"<?= !empty($isServices) ? ' aria-current="page"' : '' ?>>Services</a>
      <a href="./#clients">Clients</a>
      <a href="contact.php"<?= !empty($isContact) ? ' aria-current="page"' : '' ?>>Contact</a>
    </nav>
    <a class="button" href="contact.php?discovery=1">Request Free Discovery Call</a>
  </div>
</header>
