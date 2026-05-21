#!/bin/bash

flags=""
if [ "${WP_MULTISITE}" = "true" ]; then
  flags+=" --network"
fi

# Call 'ddev build-wc' from inside the web container
/mnt/ddev_config/commands/web/build-wc "${WC_VERSION}"

wp plugin activate woocommerce $flags
