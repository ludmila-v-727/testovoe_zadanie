<?php
try {
    $response = $b24Service
        ->core
        ->call(
            'bizproc.workflow.start',
            [
                'TEMPLATE_ID' => 1,
                'DOCUMENT_ID' => [
                    'crm', 
					'Bitrix\\Crm\\Integration\\BizProc\\Document\\Dynamic', 
					'DYNAMIC_55c1dc1c3f0d75.78875596_1'
                ],
                'PARAMETERS' => [
                    'Parameter1' => 'user_1',
					'name' => 'Стандартный',
					'description' => 'в хорошем состоянии, годен в течении 5-ти лет',
					'prace' => '1500 у.е.'
                ],
            ]
        );

    $result = $response
        ->getResponseData()
        ->getResult();

    echo 'Success: ' . print_r($result, true);
	/*crm.activity.add
   {
    "owner_type_id": 1,
    "owner_id": 1, // ID контакта
    "type_id": 2,
    "subject": "Тема письма",
    "description": "$result['name'], $result['price'], 'Bitrix\\Crm\\Integration\\BizProc\\Document\\Dynamic', 
					'DYNAMIC_55c1dc1c3f0d75.78875596_1",
    "completed": "Y",
    "created_by": 1, // ID сотрудника
    "bindings": {
        "owner_type_id": 1,
        "owner_id": 123
    }
  };*/
    // Нужная вам логика обработки данных
    processData($result);

$arFields = array{
	"owner_type_id": 1,
    "owner_id": 1, // ID контакта
    "type_id": 2,
    "subject": "Тема письма",
    "description": "$result['name'], $result['price'], 'Bitrix\\Crm\\Integration\\BizProc\\Document\\Dynamic', 
					'DYNAMIC_55c1dc1c3f0d75.78875596_1",
    "completed": "Y",
    "created_by": 1, // ID сотрудника
    "bindings": {
        "owner_type_id": 1,
        "owner_id": 123
    }
};
$ID = CCrmActivity::Add(
	$arFields,  false, true, array('REGISTER_SONET_EVENT' => true)
	);
if($ID > 0)
{
	CCrmActivity::SaveCommunications($ID, $arFields, true, false);
}


} catch (Throwable $e) {
    error_log($e->getMessage());
    echo 'Error starting workflow: ' . $e->getMessage();
}



?>