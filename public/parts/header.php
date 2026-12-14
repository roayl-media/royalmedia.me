<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= !empty($isServices) ? "Services | " : "" ?>Royal Media | Marketing Agency in Kuwait</title>
<meta name="description" content="Marketing consultation, digital marketing and branding services for small to midsize businesses in Kuwait and across the Arabian Gulf.">
<link rel="stylesheet" href="style.css?v=2">
</head>
<body id="home">
<header>
  <div class="bar">
    <a href="./"><img class="logo" src="assets/royal.svg" alt="Royal Media – Marketing Creativity"></a>
    <nav aria-label="Main">
      <a href="./"<?= empty($isServices) ? ' aria-current="page"' : '' ?>>Home</a>
      <a href="services.php"<?= !empty($isServices) ? ' aria-current="page"' : '' ?>>Services</a>
      <a href="./#clients">Clients</a>
      <a href="#contact">Contact</a>
    </nav>
    <a class="button" href="mailto:info@royalmedia.me?subject=Free%20Discovery%20Call">Request Free Discovery Call</a>
  </div>
</header>
