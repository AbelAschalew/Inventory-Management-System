<?php

    include '../models/UserClass.php';

    session_start();

    include '../models/CategoryClass.php';

    echo "<h3>Create Item Category Form Validater</h3>";

    $categoryname = $_POST['categoryname'];
    $categorydescription = $_POST['description'];

    echo "<br><br>";
    echo "Category Name = ".$categoryname."<br>";
    echo "Category Descripton = ".$categorydescription."<br>";

    // checking if 'categoryname' is unique
    $isCategorynameUnique = CategoryClass::checkCategoryname($categoryname);
    if (!$isCategorynameUnique == true) {
        $_SESSION['addnewcategoryAction'] = "NOT";
        header("location: ../views/createitemcategorypage.php");
        die();
    }

    $newCategory = new CategoryClass($categoryname, $categorydescription);

    // checking if the 'CategoryClass' works fine
    echo "<br><br>";
    echo "Checking 'CategoryClass'<br>";
    echo "Category Name = ".$newCategory->getCategoryname()."<br>";
    echo "Category Descripton = ".$newCategory->getCategorydescription()."<br>";


    // checking 'saveCategory()' method of 'CategoryClass'
    $newCategory->saveCategory();

    $_SESSION['addnewcategoryAction'] = "OK";

    include '../models/SystemLogClass.php';
    $logaction = "Created New Category(".$categoryname.")";
    $loguserid = $_SESSION['loggedInUser']->getUserID();

    SystemLogClass::storeLog($logaction, $loguserid);

    header("location: ../views/createitemcategorypage.php");
?>