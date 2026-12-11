#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# wgw3-a3f6
