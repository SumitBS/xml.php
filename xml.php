<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $myxmldata= "<?xml version='1.0' encoding='UTF-8'?>
    <note>
        <to>trump </to>
        <from>modi ji</from>
        <heading>warning</heading>
        <body> my friend doland trump , louden bhujam</body>
    </note>";    
    $xml =simplexml_load_string($myxmldata)or die("error: cannot create object");
    print_r($xml);
    ?>
</body>
</html>