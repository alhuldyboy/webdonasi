<?php
// Header khusus untuk halaman admin yang memuat skrip TinyMCE
$baseURL = '/webdonasi'; 
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo $page_title ?? 'Admin Panel'; ?></title>
  <link rel="stylesheet" href="<?php echo $baseURL; ?>/assets/css/styles.css">

  <script src="https://cdn.tiny.cloud/1/7jv813rt3x7iq88yn45flyl2ovqki34zlj1mty1tj6k4hg6l/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
  
  <script>
    tinymce.init({
      selector: 'textarea.use-editor', // Target semua textarea dengan class 'use-editor'
      plugins: 'lists link image table code help wordcount',
      toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | ' +
               'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
               'forecolor backcolor emoticons | help | fontsize',
      fontsize_formats: "8pt 10pt 12pt 14pt 18pt 24pt 36pt"
    });
  </script>
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>