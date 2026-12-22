#!/bin/bash

set -e
echo "### Installing Varnish $VARNISH_VERSION ###"
# hardcode to use ubuntu focal (20.04), which is no longer supported on github actions.
# packagecloud.io does not provide varnish 6.6 and 7.1 for newer ubuntu distributions, but the focal packages install on 22.04
VARNISH_VERSION=$VARNISH_VERSION bash -c 'curl -s https://packagecloud.io/install/repositories/varnishcache/varnish${VARNISH_VERSION//./}/script.deb.sh' | sudo env os=ubuntu dist=focal bash
sudo apt-get install varnish
if [ "$VARNISH_MODULES_VERSION" != "" ]; then sh "${GITHUB_WORKSPACE}/tests/install-varnish-modules.sh"; fi
