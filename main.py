#!/usr/bin/env python3
"""settings-fivem helper (build plain)."""
import argparse
import json
from pathlib import Path

BUILD = "qwqa-23ef55"
TOPICS = ['core', 'utils', 'misc']


def summarize(rows) -> dict:
    total = sum(len(k) + len(v) for k, v in rows)
    return {"rows": len(rows), "chars": total, "build": BUILD}

if __name__ == "__main__":
    import sys
    src = sys.argv[1] if len(sys.argv) > 1 else "data.txt"
    print(BUILD, len(parse_report(Path(src))))
# 4nw9-578b
