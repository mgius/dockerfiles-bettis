<?php

/*
 * WARNING
 *
 * This file gets modified by automatic processes and all lines that are not
 * active code (ie. comments) are lost during that process.
 *
 * If you want to document things with comments or use constants add your settings
 * in a '<NAME>.config.php' file which will be included and rendered into this file.
 *
 * Example:
 *   <?php
 *   $CONFIG = [];
 *
 * See also: https://docs.nextcloud.com/server/latest/admin_manual/configuration_server/config_sample_php_parameters.html#multiple-merged-configuration-files
 */
$CONFIG = array (
  'check_data_directory_permissions' => false,
  'forbidden_filenames' => [
    '.htaccess',
    '@eaDir',
    '@recycle',
    'Thumbs.db',
    '.DS_Store'
  ],
  'overwrite.cli.url' => 'https://nextcloud.home.markgius.com',
  'overwriteprotocol' => 'https',
  'trusted_proxies' => [
        '127.0.0.1',
        '192.168.254.1/24'
  ],
  'trashbin_retention_obligation' => '7, 7',
  'enable_previews' => false,
);
