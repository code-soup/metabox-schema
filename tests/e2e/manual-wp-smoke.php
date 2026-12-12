<?php
/**
 * Manual smoke check without bootstrapping WordPress.
 *
 * Usage: php tests/e2e/manual-wp-smoke.php
 *
 * @package CodeSoup\MetaboxSchema\Tests\E2E
 */

declare(strict_types=1);

require dirname(__DIR__, 2) . '/tests/bootstrap.php';

use CodeSoup\MetaboxSchema\Validator;

$validator = new Validator();
$schema    = array(
    'status' => array(
        'type'       => 'text',
        'validation' => array(
            'required' => true,
        ),
        'default'    => 'draft',
    ),
);

$data = $validator->validate(array('status' => 'published'), $schema);

if ($validator->has_errors()) {
    fwrite(STDERR, "Validation failed: " . json_encode($validator->get_errors()) . PHP_EOL);
    exit(1);
}

if ('published' !== $data['status']) {
    fwrite(STDERR, 'Unexpected validated value.' . PHP_EOL);
    exit(1);
}

fwrite(STDOUT, "OK: metabox-schema smoke passed.\n");
exit(0);