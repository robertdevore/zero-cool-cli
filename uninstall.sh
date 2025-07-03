#!/bin/bash

# Zero Cool CLI Uninstaller
# This script removes the Zero Cool CLI from global installation

INSTALL_DIR="/usr/local/bin"
CLI_NAME="zero-cool"

echo "🗑️  Uninstalling Zero Cool CLI..."

if [ -L "$INSTALL_DIR/$CLI_NAME" ] || [ -f "$INSTALL_DIR/$CLI_NAME" ]; then
    if sudo rm "$INSTALL_DIR/$CLI_NAME"; then
        echo "✅ Zero Cool CLI uninstalled successfully!"
        echo "🚫 'zero-cool' command is no longer available globally"
    else
        echo "❌ Failed to uninstall Zero Cool CLI"
        exit 1
    fi
else
    echo "ℹ️ Zero Cool CLI is not installed globally"
fi
