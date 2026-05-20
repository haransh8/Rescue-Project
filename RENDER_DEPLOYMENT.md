# Render Deployment Guide

## Prerequisites
- Render account (https://render.com)
- GitHub repository connected to Render
- Environment variables configured on Render

## Deployment Configuration Files

### 1. **render.yaml** 
Configuration file that tells Render how to build and run your Laravel application.
- **Build Command**: Installs dependencies, builds assets, and caches configuration
- **Start Command**: Runs migrations and starts the Laravel server
- **Environment Variables**: Pre-configured for production

### 2. **Procfile**
Backup process configuration for Render:
- `web`: Starts the Laravel application server
- `release`: Runs migrations before deployment (only if using Procfile)

### 3. **deploy.sh**
Optional deployment script for more advanced setup (chmod +x before using).

## Setup Instructions

### Step 1: Connect Repository to Render
1. Go to https://render.com/dashboard
2. Click "New +" → "Web Service"
3. Connect your GitHub repository (mohitparmar0602/rescue-platform)
4. Choose "Yes" for using render.yaml

### Step 2: Configure Environment Variables on Render
Add these environment variables in Render dashboard:

**Required:**
```
APP_KEY=               # Generate with: php artisan key:generate (run locally first)
APP_URL=https://your-app-name.onrender.com
```

**Recommended:**
```
APP_ENV=production
APP_DEBUG=false
LOG_CHANNEL=stderr
MAIL_MAILER=log
SESSION_DRIVER=file
CACHE_STORE=file
```

### Step 3: Generate APP_KEY Locally
If you haven't already, generate a Laravel application key:
```bash
php artisan key:generate
```
Copy the `APP_KEY` value from your `.env` file and paste it into Render environment variables.

### Step 4: Deploy
1. Push your code to GitHub
2. Render will automatically deploy using the render.yaml configuration
3. Migrations will run automatically on the first deployment

## Database
- **Type**: SQLite (file-based)
- **Location**: `database/database.sqlite`
- **Persistence**: SQLite database is stored in Render's persistent disk
- **Note**: Ensure `/database` directory is writable

## File Permissions
The `storage/` and `bootstrap/cache/` directories must be writable:
- These are automatically set during deployment
- If you encounter permission errors, run: `php artisan cache:clear`

## Logging
Logs are written to:
- **Local**: `storage/logs/laravel.log`
- **Production (Render)**: stderr (viewable in Render dashboard)

## Troubleshooting

### Issue: "Target class [App\Http\Controllers\...] does not exist"
**Solution**: Run migrations:
```bash
php artisan migrate --force
```

### Issue: Permission denied on storage/
**Solution**: Check file permissions in Render dashboard or re-deploy.

### Issue: Views not found
**Solution**: The view cache may be stale. Clear it:
```bash
php artisan view:clear
```

### Issue: Database not found
**Solution**: 
1. Ensure SQLite is in `/database/database.sqlite`
2. Check migrations have run: View deploy logs in Render
3. Verify `DB_CONNECTION=sqlite` in environment variables

## Performance Tips
1. Use configuration caching: `php artisan config:cache`
2. Use route caching: `php artisan route:cache`
3. Use view caching: `php artisan view:cache`
   *(These are already included in render.yaml build command)*

## Monitoring
- View logs: Render dashboard → Logs tab
- Check deployment status: Render dashboard → Deployments tab
- Monitor performance: Render dashboard → Metrics tab

## Update & Redeployment
After code changes:
1. Push to GitHub
2. Render automatically triggers a new deployment
3. Migrations run automatically on each deployment

---

For more help: https://render.com/docs/deploy-laravel
