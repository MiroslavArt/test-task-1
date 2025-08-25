<?php
//\Bitrix\Main\Loader::includeModule('tasks');

spl_autoload_register(function($className) {
    $customClasses = [
        strtolower('Bitrix\Tasks\Internals\Effective') => 
            '/local/modules/miroslav.test/standard_classes_replacement/modules/tasks/lib/internals/effective.php'
    ];
    $className = strtolower($className);
    if(isset($customClasses[$className])) {
        $filePath = $_SERVER['DOCUMENT_ROOT'] . $customClasses[$className];
        if (file_exists($filePath)) {
            require_once $filePath;
            return true;
        }
    }
    
    return false;
},false,true);