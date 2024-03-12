#!/bin/bash

set -e

export NODE_OPTIONS="--max-old-space-size=6096"

echo "Preparing frontend..."
yarn -s > /dev/null 2>&1
echo "Generating PDF..."
yarn -s pdf > /dev/null 2>&1
echo "Generating types..."
yarn -s generate > /dev/null 2>&1
echo "Building nodifi-react..."
yarn -s workspace nodifi-react build > /dev/null 2>&1
echo "Building federated nodifi-react..."
yarn -s workspace nodifi-react build-federation > /dev/null 2>&1
echo "Building nodifi-react storybook..."
yarn -s workspace nodifi-react build-storybook > /dev/null 2>&1
echo "Building nodifi-react files..."
yarn -s workspace nodifi-react build-files > /dev/null 2>&1
echo "Building nodifi-inertia widget..."
yarn -s workspace nodifi-inertia widget:build > /dev/null 2>&1
echo "Building nodifi-inertia..."
yarn -s workspace nodifi-inertia build > /dev/null 2>&1
