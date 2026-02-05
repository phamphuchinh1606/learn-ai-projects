#!/bin/bash

# Helper script for Docker Compose commands
# Supports both docker-compose (v1) and docker compose (v2)

# Detect which version is available
if command -v docker-compose &> /dev/null; then
    DOCKER_COMPOSE="docker-compose"
elif docker compose version &> /dev/null; then
    DOCKER_COMPOSE="docker compose"
else
    echo "Error: Neither docker-compose nor docker compose is available"
    exit 1
fi

# Execute the command with all arguments
$DOCKER_COMPOSE "$@"
