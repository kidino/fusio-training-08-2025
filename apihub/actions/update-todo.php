<?php
/** @var \Fusio\Engine\RequestInterface $request */
/** @var \Fusio\Engine\ContextInterface $context */
/** @var \Fusio\Engine\ConnectorInterface $connector */
/** @var \Fusio\Engine\Response\FactoryInterface $response */

$connection = $connector->getConnection('company-db');
$userId = $context->getUser()->getId();
$todoId = $request->get('id');

// Fetch the todo to ensure ownership
$todo = $connection->fetchAssociative(
    'SELECT * FROM todos WHERE id = ? AND user_id = ?',
    [$todoId, $userId]
);

if (!$todo) {
    return $response->build(404, [], ['success' => false, 'error' => 'Todo not found']);
}

// Toggle status and set timestamps
$newStatus = $todo['status'] == 0 ? 1 : 0;
$completedAt = $newStatus == 1 ? date('Y-m-d H:i:s') : null;

$connection->update('todos', [
    'status' => $newStatus,
    'completed_at' => $completedAt
], ['id' => $todoId]);

return $response->build(200, [], [
    'success' => true,
    'id' => $todoId,
    'status' => $newStatus,
    'completed_at' => $completedAt
]);
