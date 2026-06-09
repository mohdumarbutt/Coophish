#!/usr/bin/env bash

# cleanup.sh - Remove all generated files, captures, and logs

echo "[*] Running cleanup..."

# Remove capture directories and files
rm -rf captures
rm -f saved.ip.txt
rm -f saved.locations.txt
rm -f ip_log.txt
rm -f *.log

# Remove temporary files
rm -f ngrok.log cloudflared.log
rm -f index.php

echo "[+] Cleanup complete. All captured data removed."