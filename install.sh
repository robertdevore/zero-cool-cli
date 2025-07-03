#!/bin/bash

# Zero Cool CLI Installer
# This script installs the Zero Cool CLI globally

INSTALL_DIR="/usr/local/bin"
SOURCE_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
CLI_NAME="zero-cool"

echo "🚀 Installing Zero Cool CLI..."
echo "📁 Source: $SOURCE_DIR"
echo "📍 Target: $INSTALL_DIR/$CLI_NAME"

# Check if install directory exists
if [ ! -d "$INSTALL_DIR" ]; then
    echo "❌ Install directory $INSTALL_DIR does not exist"
    echo "💡 Try: mkdir -p $INSTALL_DIR"
    exit 1
fi

# Create symlink
if sudo ln -sf "$SOURCE_DIR/$CLI_NAME" "$INSTALL_DIR/$CLI_NAME"; then
    echo "✅ Zero Cool CLI installed successfully!"
    echo "🎯 You can now use 'zero-cool' from anywhere"
    echo ""
    echo "🧪 Test it:"
    echo "   zero-cool zero-cool"
    echo "   zero-cool hack-the-planet"
    echo "   zero-cool whoami"
else
    echo "❌ Installation failed"
    exit 1
fi
