#!/bin/bash

set -e

if [ ! -f ".airdrop_skip" ]; then
    echo "Preparing frontend..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s > /dev/null 2>&1

    echo "Generating PDF..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s pdf > /dev/null 2>&1

    echo "Generating types..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s generate > /dev/null 2>&1

    echo "Building nodifi-react..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s workspace nodifi-react build > /dev/null 2>&1

    echo "Building federated nodifi-react..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s workspace nodifi-react build-federation > /dev/null 2>&1

    echo "Building nodifi-react storybook..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s workspace nodifi-react build-storybook > /dev/null 2>&1

    echo "Building nodifi-react files..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s workspace nodifi-react build-files > /dev/null 2>&1

    echo "Building nodifi-inertia widget..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s workspace nodifi-inertia widget:build > /dev/null 2>&1

    echo "Building nodifi-inertia..."
    NODE_OPTIONS="--max-old-space-size=6096" yarn -s workspace nodifi-inertia build > /dev/null 2>&1
fi
