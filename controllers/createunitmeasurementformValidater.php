<?php

    include '../models/UserClass.php';

    session_start();

    include '../models/UnitofmeasurementClass.php';

    echo "<h3>Create Unit Measurement Form Validater</h3>";

    $unitname = $_POST['unitname'];
    $unitdescription = $_POST['description'];

    echo "<br><br>";
    echo "Unit Name = ".$unitname."<br>";
    echo "Unit Description = ".$unitdescription."<br>";

    // checking if the unitname is unique
    $isUnitnameUnique = UnitofmeasurementClass::checkUnitnameunique($unitname);
    if (!$isUnitnameUnique) {
        $_SESSION['createnewunitAction'] = "NOT";
        header("location: ../views/createunitmeasurementpage.php");
        die();
    }

    $newUnit = new UnitofmeasurementClass($unitname, $unitdescription);

    // checking if the 'UnitofmeasurementClass' works properly
    echo "<br><br>";
    echo "Checking the 'UnitofmeasurementClass'<br>";
    echo "Unit Name = ".$newUnit->getUnitname()."<br>";
    echo "Unit Description = ".$newUnit->getUnitdescription()."<br>";

    // checking saveUnit() method
    $newUnit->saveUnit();

    $_SESSION['createnewunitAction'] = "OK";

    include '../models/SystemLogClass.php';
    $logaction = "Created New Unit(".$unitname.")";
    $loguserid = $_SESSION['loggedInUser']->getUserID();

    SystemLogClass::storeLog($logaction, $loguserid);

    header("location: ../views/createunitmeasurementpage.php");

?>