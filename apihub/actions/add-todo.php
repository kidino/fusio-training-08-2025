<?php
/** @var \Fusio\Engine\RequestInterface $request */
/** @var \Fusio\Engine\ContextInterface $context */
/** @var \Fusio\Engine\ConnectorInterface $connector */
/** @var \Fusio\Engine\Response\FactoryInterface $response */

$connection = $connector->getConnection('company-db');
$data = $request->getPayload();
$userId = $context->getUser()->getId();

if (empty($data->task)) {
    return $response->build(400, [], ['success' => false, 'error' => 'Task is required']);
}

$insertData = [
    'task' => $data->task,
    'status' => 0,
    'user_id' => $userId,
    'created_at' => date('Y-m-d H:i:s'),
    'completed_at' => null
];

$connection->insert('todos', $insertData);
$todoId = $connection->lastInsertId();

return $response->build(201, [], ['success' => true, 'id' => $todoId, 'data' => $insertData]);
