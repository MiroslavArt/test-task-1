<?php

namespace Miroslav\Test\Events;

use Bitrix\Main\Diag\Debug;
use Bitrix\Main\EventManager;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Loader;
use CJSCore;

/**
 * Class for Main events
 **/
class MainEvents
{

    /**
     * @return void
     */
    public static function onProlog()
    {
        $eventManager = EventManager::getInstance();

        $eventManager->addEventHandler(
            'main',
            'OnEpilog',
            [MainEvents::class,'onEpilog']
        );

        \CJSCore::RegisterExt('miroslav_interface_deals', [
            "js" => "/local/js/miroslav.test/crm/deals/script.js",
        ]);
        \CJSCore::RegisterExt('miroslav_interface_tasks', [
            "js" => "/local/js/miroslav.test/tasks/script.js",
        ]);
    }

    public static function onEpilog()
    {
        global $USER;

        $urlTemplates = [
            'deal_detail' => ltrim(Option::get('crm', 'path_to_deal_details', '', SITE_ID), '/'),
            'task_detail' => 'company/personal/user/#user_id#/tasks/task/edit/#task_id#/',
            //'task_view' => 'company/personal/user/#user_id#/tasks/task/view/#task_id#/'
        ];

        $asset = Asset::getInstance();

        $page = \CComponentEngine::parseComponentPath('/', $urlTemplates, $arVars);
        if ($page == 'deal_detail') {
            $hidecontacts = Option::get('miroslav.test', 'main_hidecontacts');
            if($hidecontacts=='Y') {
                \CJSCore::init(['jquery3', 'miroslav_interface_deals']);
                $asset->addString('<script>BX.ready(function () {BX.Miroslav.Test.Crm.Deals.init
                    ();});</script>');
            }
        } elseif($page =='task_detail') {
            //\Bitrix\Main\Diag\Debug::writeToFile($page, "tid0 ".date('Y-m-d H:i:s'), "page.log");
            // добавить проверку - пользователь не админ и не постановщик
            $disViolations = Option::get('miroslav.test', 'main_hidecontacts');
            if($disViolations=='Y') {
                if(!$USER->isAdmin()) {
                    $taskid = $arVars['task_id'];
                    //\Bitrix\Main\Diag\Debug::writeToFile($taskid, "tid1 ".date('Y-m-d H:i:s'), "page.log");
                    $taskd = \CTasks::GetList(
                        Array(""),
                        ['ID'=>$taskid],
                        ['ID', 'CREATED_BY']
                    )->Fetch();
                    \Bitrix\Main\Diag\Debug::writeToFile($taskd, "tid2 ".date('Y-m-d H:i:s'), "page.log");
                    if($taskd['CREATED_BY']!=$USER->GetID()) {
                        //\Bitrix\Main\Diag\Debug::writeToFile('hit', "tid3 ".date('Y-m-d H:i:s'), "page.log");
                        \CJSCore::init(['jquery3', 'miroslav_interface_tasks']);
                        $uf = Option::get('miroslav.test', 'main_hideefficuf');
                        if($uf) {
                            $asset->addString('<script>BX.ready(function () {BX.Miroslav.Test.Tasks.init
                                ("'.$uf.'");});</script>');
                        }
                    }   
                }               
            }
        }
    }
}