#!/bin/sh
set -eu
while IFS= read -r line; do
  printf '%s\n' "$line"
done < presets.txt
# 9r3r-d9c0
