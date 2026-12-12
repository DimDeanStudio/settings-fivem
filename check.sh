#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# 6frx-3c92
