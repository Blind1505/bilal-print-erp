<!DOCTYPE html>
<html lang="en">

<head>
    <?= $this->include('partials/head') ?>
</head>
<body class ="bg-light">
    <div class ="container">
        <?= $this->renderSection('content') ?>  
    </div>
    <?= $this->include('partials/scripts') ?>   
   
</body>
</html>