<?php return array(
    'root' => array(
        'name' => 'shotcowboystyle/proxycheck-plugin',
        'pretty_version' => 'dev-master',
        'version' => 'dev-master',
        'reference' => '5d20215318fb0c6c99665383c92aaca12b4c8335',
        'type' => 'wordpress-plugin',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        'shotcowboystyle/proxycheck' => array(
            'pretty_version' => 'dev-main',
            'version' => 'dev-main',
            'reference' => '40b084485dd5e4bf98cdb8f33577f0f7da930bf5',
            'type' => 'library',
            'install_path' => __DIR__ . '/../shotcowboystyle/proxycheck',
            'aliases' => array(
                0 => '9999999-dev',
            ),
            'dev_requirement' => false,
        ),
        'shotcowboystyle/proxycheck-plugin' => array(
            'pretty_version' => 'dev-master',
            'version' => 'dev-master',
            'reference' => '5d20215318fb0c6c99665383c92aaca12b4c8335',
            'type' => 'wordpress-plugin',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
    ),
);
