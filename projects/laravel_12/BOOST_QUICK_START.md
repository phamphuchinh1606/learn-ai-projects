# 🚀 Quick Start: Using Laravel Boost

## ✅ Installation Complete!

Laravel Boost is now installed and ready to use.

## How to Start Using Boost

### Option 1: Use with Your Current AI Agent (Gemini in VS Code)

Since you're currently using Gemini in VS Code, Boost is already configured!

**Just restart VS Code and ask me:**

```
"Show me the database schema for all tables"
"List all routes in this Laravel application"
"Search for UserRepository in the codebase"
"What Laravel version is this project using?"
```

I (Gemini) can now:
- ✅ Search your codebase
- ✅ Inspect database schema
- ✅ Read application logs
- ✅ Access Laravel documentation
- ✅ Run Tinker commands
- ✅ Generate code following your patterns

### Option 2: Use with Cursor

If you have Cursor IDE installed:

1. Open this project in Cursor
2. Boost will connect automatically (configured in `.cursor/mcp.json`)
3. Ask Cursor's AI to inspect your Laravel app

### Option 3: Use with Claude Code

If you have Claude Code desktop app:

1. Restart Claude Code
2. Boost MCP server is configured
3. Ask Claude about your Laravel application

## Quick Test

**Ask your AI agent (me or others):**

### Test 1: Codebase Knowledge
```
"What architectural pattern does this Laravel project use?"
```

**Expected**: I should identify the Repository-Service-Interface pattern from your code.

### Test 2: Database Inspection
```
"Show me all database tables and their columns"
```

**Expected**: List of tables from your MySQL database.

### Test 3: Route Listing
```
"List all API routes"
```

**Expected**: List of routes from `routes/api.php`.

### Test 4: Code Generation
```
"Generate a CategoryRepository following the project's pattern"
```

**Expected**: Complete Repository with Interface, following `.agent/rules/php.md`.

## Available Boost Commands

```bash
# Start MCP server (usually automatic)
docker compose exec php php artisan boost:mcp

# Update Boost configuration
docker compose exec php php artisan boost:update

# Add custom skills
docker compose exec php php artisan boost:add-skill

# Reinstall/Reconfigure
docker compose exec php php artisan boost:install
```

## What Boost Can Do

### 1. **Codebase Search**
Ask: "Find all classes that implement UserRepositoryInterface"

### 2. **Database Inspection**
Ask: "What indexes exist on the users table?"

### 3. **Run Tinker**
Ask: "Run tinker: User::where('email', 'admin@example.com')->first()"

### 4. **Read Logs**
Ask: "Show me errors from the last hour"

### 5. **Documentation Search**
Ask: "How do I use Laravel's queue system?"

### 6. **Route Analysis**
Ask: "Which routes are protected by auth middleware?"

### 7. **Config Inspection**
Ask: "What database driver is configured?"

### 8. **Code Generation**
Ask: "Generate a PostService with CRUD methods"

## Files to Know

### Configuration
- `.mcp.json` - MCP server configuration (Docker-aware)
- `boost.json` - Boost settings
- `.cursor/mcp.json` - Cursor integration
- `.vscode/mcp.json` - VS Code integration

### Documentation
- `BOOST_INTEGRATION.md` - Full integration guide
- `BOOST_SETUP_COMPLETE.md` - Installation summary
- `.agent/skills/laravel-dev/BOOST_INTEGRATION.md` - Skill documentation

### Guidelines (Auto-generated)
- `.guidelines/` - Laravel best practices for AI

## Integration with Custom Rules

Boost now works **together** with your custom rules:

```
Your Request → AI Agent
                ↓
    ┌───────────┴───────────┐
    ↓                       ↓
Custom Rules          Laravel Boost
(.agent/rules/)       (MCP Server)
    ↓                       ↓
    └───────────┬───────────┘
                ↓
        Perfect Code!
```

**Example:**

**You ask**: "Create a ProductRepository"

**AI uses:**
1. ✅ Custom rules: Repository-Service-Interface pattern
2. ✅ Custom rules: Type safety standards
3. ✅ Boost: Laravel best practices
4. ✅ Boost: Your codebase context
5. ✅ Boost: Existing code patterns

**Result**: Perfect Repository that matches your architecture! 🎯

## Tips

1. **Be Specific**: "Generate ProductRepository with all CRUD methods"
2. **Reference Patterns**: "Following the UserRepository pattern"
3. **Ask for Context**: "What's the current database structure?"
4. **Request Validation**: "Does this code follow the project's rules?"

## Troubleshooting

### "AI doesn't seem to use Boost"

1. Restart your AI agent/IDE
2. Verify `.mcp.json` exists
3. Check Docker is running: `docker compose ps`

### "Can't connect to database"

```bash
# Check MySQL is running
docker compose ps mysql

# Check connection in .env
cat .env | grep DB_
```

### "MCP server errors"

```bash
# Check installation
docker compose exec php composer show laravel/boost

# Reinstall if needed
docker compose exec php php artisan boost:install
```

## Next Steps

1. ✅ **Restart VS Code** (to load MCP server)
2. ✅ **Ask me** to inspect your Laravel application
3. ✅ **Try generating** some code
4. ✅ **Explore** what Boost can do

**Ready to boost your Laravel development! 🚀**

---

**Need Help?**
- Full docs: `BOOST_INTEGRATION.md`
- Custom rules: `.agent/rules/php.md`
- Laravel docs: https://boost.laravel.com
