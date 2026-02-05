# Laravel Boost Integration

Laravel Boost is an officially maintained package that provides AI agents with tools and context to interact with your Laravel application through a Model Context Protocol (MCP) server.

## What is Laravel Boost?

Laravel Boost enhances AI-assisted development by:
- **Codebase Interaction**: AI can read, index, and understand your Laravel codebase
- **Database Inspection**: Query and inspect database schema
- **Documentation API**: Access 17,000+ pieces of Laravel-specific information
- **Code Generation**: Generate code following Laravel best practices
- **Debugging**: Pull browser and server logs
- **Laravel Tinker Integration**: Execute code in Tinker environment

## Installation

### 1. Install Package

```bash
docker compose exec php composer require laravel/boost --dev
```

### 2. Run Boost Installer

```bash
docker compose exec php php artisan boost:install
```

Select features:
- ✅ AI Guidelines
- ✅ Agent Skills
- ✅ Boost MCP Server Configuration

Configure for supported AI agents:
- Claude Code
- Cursor
- Gemini CLI
- GitHub Copilot

## Configuration Files

After installation, Boost creates:

### `.mcp.json`
MCP server configuration for running Boost:
```json
{
    "mcpServers": {
        "laravel-boost": {
            "command": "php",
            "args": [
                "artisan",
                "boost:mcp"
            ]
        }
    }
}
```

### `boost.json`
Boost configuration:
```json
{
    "agents": [
        "claude_code",
        "gemini",
        "cursor",
        "copilot"
    ],
    "herd_mcp": false,
    "mcp": true,
    "sail": false
}
```

## Running Boost MCP Server

### Start MCP Server

```bash
# Via Artisan
docker compose exec php php artisan boost:mcp

# Or let your AI agent start it automatically
```

The MCP server provides these tools to AI:

1. **codebase_search** - Search through your codebase
2. **database_schema** - Inspect database schema
3. **run_tinker** - Execute code via Laravel Tinker
4. **query_database** - Query your database
5. **read_logs** - Access application logs
6. **search_documentation** - Search Laravel documentation
7. **list_routes** - List all application routes
8. **view_config** - View configuration values
9. **list_jobs** - View queue jobs
10. **inspect_model** - Inspect Eloquent models
... and more!

## Using with AI Agents

### Cursor (VS Code)

Boost automatically configured `.cursor/mcp.json`:
- Cursor will connect to Boost MCP server automatically
- Access via Cursor's AI panel

### Claude Code (Desktop App)

Configuration added to Claude Code settings:
- Restart Claude Code to load the MCP server
- Ask Claude to inspect your Laravel app

### Gemini CLI

Run with Gemini:
```bash
gemini chat --mcp-server laravel-boost
```

### GitHub Copilot

Configuration added to `.vscode/mcp.json`:
- Restart VS Code
- Copilot Chat can now access Boost tools

## Available Commands

```bash
# Start MCP server
php artisan boost:mcp

# Install/Update Boost
php artisan boost:install

# Generate AI guidelines
php artisan boost:guidelines

# List available tools
php artisan boost:tools
```

## AI Guidelines

Boost creates `.guidelines/` directory with Laravel best practices:
- Architecture patterns
- Coding standards
- Testing guidelines
- Security practices

These guidelines are automatically provided to AI agents through the MCP server.

## Integration with Custom Agent Rules

Laravel Boost complements our custom `.agent/` rules:

### Our Custom Rules (`.agent/rules/php.md`)
- Repository-Service-Interface pattern
- Strict type safety
- Parameter naming standards
- Exception handling rules

### Boost Guidelines (`.guidelines/`)
- Laravel framework best practices
- Official Laravel patterns
- Documentation references

**Together they provide:**
1. Custom architectural patterns (from `.agent/`)
2. Laravel framework expertise (from Boost)
3. AI-powered code generation
4. Context-aware assistance

## Docker Configuration

Since we're using Docker Compose (not Sail), ensure MCP server runs in container:

```json
// .mcp.json
{
    "mcpServers": {
        "laravel-boost": {
            "command": "docker",
            "args": [
                "compose",
                "exec",
                "-T",
                "php",
                "php",
                "artisan",
                "boost:mcp"
            ]
        }
    }
}
```

## Example Usage

### Ask AI to Inspect Database

```
"Show me the database schema for the users table"
```

Boost will use `database_schema` tool to inspect and return schema.

### Ask AI to Generate Code

```
"Create a ProductRepository following the project pattern"
```

Boost provides:
1. Laravel framework knowledge
2. Our custom Repository pattern (from `.agent/rules/`)
3. Generates compliant code

### Ask AI to Debug

```
"Check the application logs for errors in the last hour"
```

Boost uses `read_logs` tool to fetch and analyze logs.

## Best Practices

1. **Keep Boost Updated**: `composer update laravel/boost --dev`
2. **Sync Guidelines**: Run `php artisan boost:guidelines` after major changes
3. **Review AI Suggestions**: AI-generated code should be reviewed
4. **Combine with Custom Rules**: Use both Boost and `.agent/rules/` together

## Troubleshooting

### MCP Server Not Starting

```bash
# Check logs
docker compose exec php php artisan boost:mcp --verbose

# Verify configuration
cat .mcp.json
```

### AI Agent Not Connecting

1. Restart AI agent application
2. Verify `.cursor/mcp.json` or `.vscode/mcp.json` exists
3. Check Docker container is running

### Tools Not Working

```bash
# List available tools
docker compose exec php php artisan boost:tools

# Test specific tool
docker compose exec php php artisan boost:test codebase_search
```

## Resources

- **Official Docs**: https://boost.laravel.com
- **MCP Protocol**: https://modelcontextprotocol.io
- **Laravel News**: https://laravel-news.com/laravel-boost

## Next Steps

After installation:

1. ✅ Restart your AI agent (Cursor, Claude Code, etc.)
2. ✅ Ask AI to inspect your Laravel application
3. ✅ Try generating code following your patterns
4. ✅ Use AI debugging with log access

**Your AI agent now has direct access to your Laravel application! 🚀**
