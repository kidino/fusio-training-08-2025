<?php
/** @var \Fusio\Engine\RequestInterface $request */
/** @var \Fusio\Engine\ContextInterface $context */
/** @var \Fusio\Engine\ConnectorInterface $connector */
/** @var \Fusio\Engine\Response\FactoryInterface $response */

$connection = $connector->getConnection('company-db');
$userId = $context->getUser()->getId();

$todos = $connection->fetchAllAssociative(
    'SELECT * FROM todos WHERE user_id = ? ORDER BY created_at DESC',
    [$userId]
);

return $response->build(200, [], ['success' => true, 'data' => $todos]);
