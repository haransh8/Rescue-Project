# Render Deployment Checklist ✅

## Files Created/Modified
- ✅ `render.yaml` - Render deployment configuration
- ✅ `Procfile` - Updated with release phase for migrations
- ✅ `deploy.sh` - Deployment helper script
- ✅ `RENDER_DEPLOYMENT.md` - Complete deployment guide

## Quick Start (5 Steps)

### 1️⃣ Generate APP_KEY Locally (if not done)
```bash
php artisan key:generate
# Copy the APP_KEY value from .env
```

### 2️⃣ Push to GitHub
```bash
git add render.yaml Procfile deploy.sh RENDER_DEPLOYMENT.md RENDER_QUICKSTART.md
git commit -m "Add Render deployment configuration"
git push
```

### 3️⃣ Create Web Service on Render
1. Go to https://render.com/dashboard
2. Click "New +" → "Web Service"
3. Connect your GitHub repository: **mohitparmar0602/rescue-platform**
4. Choose "Yes, I want to use render.yaml" when prompted

### 4️⃣ Add Environment Variables in Render Dashboard
**Essential:**
- `APP_KEY` - Paste the value from your local .env
- `APP_URL` - Set to `https://your-service-name.onrender.com`

**Optional (already in render.yaml):**
- Other production configs are pre-configured

### 5️⃣ Deploy
1. Click "Create Web Service"
2. Wait for build to complete (~3-5 minutes)
3. Check the Logs tab to verify migrations ran successfully
4. Access your app at `https://your-service-name.onrender.com`

## What Happens During Deployment

### Build Phase
- Composer dependencies installed (`--no-dev --optimize-autoloader`)
- NPM packages installed
- Frontend assets built (Vite/Tailwind)
- Laravel configurations cached for performance

### Release Phase (runs before app starts)
- Database migrations run automatically
- App server starts on dynamic PORT

### Features
✅ Auto-migrations on every deploy  
✅ SQLite database (file-based, no setup needed)  
✅ Production-optimized caching  
✅ Automatic HTTPS  
✅ GitHub auto-deploy on push  

## Important Notes

⚠️ **SQLite Database**: Stored in persistent disk at `/database/database.sqlite`

⚠️ **File Permissions**: `storage/` and `bootstrap/cache/` must be writable (handled by render.yaml)

⚠️ **First Deploy**: May take 3-5 minutes on free tier. Be patient.

⚠️ **Logs**: View real-time logs in Render dashboard under "Logs" tab

## Troubleshooting

**If deployment fails:**
1. Check Render dashboard "Logs" tab for error messages
2. Verify `APP_KEY` is set in environment variables
3. Check composer.json compatibility with PHP 8.3+
4. See `RENDER_DEPLOYMENT.md` for detailed troubleshooting

**If app crashes after deploy:**
1. Check logs for error messages
2. Verify all migrations completed: look for "migrate" in logs
3. Clear cache locally and redeploy: `git push` triggers new build

## Next Steps
1. Review `RENDER_DEPLOYMENT.md` for detailed guide
2. Create Render account if you haven't
3. Connect GitHub to Render
4. Follow the 5-step Quick Start above
5. Monitor first deployment in Render dashboard

---

**Need Help?**
- Render Docs: https://render.com/docs/deploy-laravel
- Laravel Docs: https://laravel.com/docs/deployment
- Contact: support@render.com
