# Deployment Guide

This guide helps you deploy the Packers And Movers landing page to production.

## Deployment Options

### Option 1: Static Hosting (Recommended for HTML Version)

Best for the standalone HTML version. Fast, free, and easy to deploy.

#### A. Netlify (Easiest)

**Step 1: Create Netlify Account**
1. Go to https://www.netlify.com/
2. Sign up for a free account

**Step 2: Deploy via Drag & Drop**
1. Go to your Netlify dashboard
2. Drag the entire `service-landing-page` folder into the "Sites" area
3. Your site will be live instantly with a random URL like `random-name.netlify.app`

**Step 3: Custom Domain (Optional)**
1. Go to Site Settings → Domain Management
2. Add your custom domain or buy one from Netlify

#### B. Vercel

**Step 1: Create Vercel Account**
1. Go to https://vercel.com/
2. Sign up for a free account

**Step 2: Deploy via CLI**
```bash
npm install -g vercel
cd c:/Users/Lohith/Documents/service-landing-page
vercel
```

**Step 3: Follow the prompts**
- Project name: packers-movers-landing
- Build command: (leave blank)
- Output directory: (leave blank)

#### C. GitHub Pages

**Step 1: Create GitHub Repository**
1. Go to https://github.com/new
2. Create a new repository named `packers-movers-landing`
3. Upload your files

**Step 2: Enable GitHub Pages**
1. Go to Repository Settings → Pages
2. Source: Deploy from a branch
3. Branch: main / (root)
4. Click Save

Your site will be available at: `https://yourusername.github.io/packers-movers-landing/`

#### D. AWS S3 (Free Tier)

**Step 1: Create S3 Bucket**
1. Go to AWS Console → S3
2. Create bucket: `packers-movers-landing`
3. Uncheck "Block all public access"
4. Enable static website hosting

**Step 2: Upload Files**
1. Upload all files from `service-landing-page` folder
2. Set bucket policy to public read

**Step 3: Access**
Your site will be at: `http://packers-movers-landing.s3-website-region.amazonaws.com/`

### Option 2: WordPress Hosting (For WordPress Version)

Best if you want WordPress CMS features and form handling.

#### A. Shared Hosting (Bluehost, HostGator, SiteGround)

**Step 1: Purchase Hosting**
- Bluehost: https://www.bluehost.com/ (starts at $2.95/month)
- SiteGround: https://www.siteground.com/ (starts at $2.99/month)
- HostGator: https://www.hostgator.com/ (starts at $2.75/month)

**Step 2: Install WordPress**
1. Log in to hosting cPanel
2. Use "1-Click WordPress Install"
3. Follow the setup wizard

**Step 3: Upload Theme Files**
1. Use FTP or File Manager
2. Navigate to `/wp-content/themes/your-theme/`
3. Upload WordPress files from the integration guide

**Step 4: Create Page**
1. Log in to WordPress admin
2. Create new page
3. Select "Packers And Movers Landing Page" template
4. Publish

#### B. WordPress.com (Managed)

**Step 1: Create Account**
1. Go to https://wordpress.com/
2. Sign up for a plan (Business plan required for custom themes)

**Step 2: Install Custom Theme**
1. Go to My Site → Appearance → Themes
2. Upload your theme files
3. Activate the theme

**Step 3: Create Page**
1. Create new page with the template
2. Set as homepage

#### C. Cloud Hosting (DigitalOcean, Linode)

**Step 1: Create Server**
1. Create a droplet (DigitalOcean) or instance (Linode)
2. Choose Ubuntu 20.04 or 22.04
3. $5/month plan is sufficient

**Step 2: Install LAMP Stack**
```bash
sudo apt update
sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql
```

**Step 3: Install WordPress**
```bash
cd /var/www/html
sudo wget https://wordpress.org/latest.tar.gz
sudo tar -xzf latest.tar.gz
sudo mv wordpress packers-movers
```

**Step 4: Configure**
1. Create MySQL database
2. Configure wp-config.php
3. Complete WordPress installation

**Step 5: Upload Theme Files**
Follow the integration guide to upload theme files

### Option 3: Free Hosting (For Testing)

#### A. 000webhost

1. Go to https://www.000webhost.com/
2. Create free account
3. Upload files via FTP
4. Access at your subdomain

#### B. InfinityFree

1. Go to https://infinityfree.net/
2. Create free account
3. Upload files via online file manager
4. Access at your subdomain

## Quick Deployment Recommendation

**For fastest deployment:** Use Netlify (drag & drop, 2 minutes)

**For WordPress:** Use SiteGround shared hosting (easy WordPress install)

**For free hosting:** Use GitHub Pages or Netlify free tier

## Post-Deployment Checklist

- [ ] Test all links and buttons
- [ ] Verify contact form works
- [ ] Check mobile responsiveness
- [ ] Test on different browsers
- [ ] Update contact information
- [ ] Add analytics (Google Analytics)
- [ ] Set up SSL certificate
- [ ] Configure custom domain
- [ ] Add favicon
- [ ] Optimize images
- [ ] Test page speed (Google PageSpeed Insights)

## Custom Domain Setup

### Netlify
1. Buy domain from Namecheap, GoDaddy, or Netlify
2. Add domain in Netlify Site Settings
3. Update DNS records at domain registrar

### Vercel
1. Add domain in project settings
2. Update DNS records as instructed

### GitHub Pages
1. Go to repository Settings → Pages
2. Add custom domain
3. Update DNS records with CNAME file

## SSL Certificate

Most modern hosts provide free SSL via Let's Encrypt:
- Netlify: Automatic
- Vercel: Automatic
- GitHub Pages: Automatic
- Shared hosting: Usually included
- Cloud hosting: Install Certbot

## Performance Optimization

1. **Image Optimization**
   - Use TinyPNG or ImageOptim
   - Serve WebP format when possible

2. **Enable Compression**
   - Gzip compression on server
   - Most hosts enable by default

3. **CDN**
   - Use Cloudflare (free)
   - Point your domain to Cloudflare
   - Cloudflare caches and speeds up your site

4. **Minification**
   - Minify CSS and JS
   - Use online tools or build process

## Analytics Setup

### Google Analytics
1. Go to https://analytics.google.com/
2. Create property
3. Add tracking code to your site
4. For WordPress: Use GA4 plugin
5. For static: Add code to head section

## Backup Strategy

### Static Hosting
- Keep local copy of files
- Use Git for version control
- Netlify has automatic backups

### WordPress
- Use UpdraftPlus or BackWPup plugin
- Schedule regular backups
- Store backups off-site

## Security

### Static Hosting
- Enable HTTPS
- Use strong passwords
- Keep dependencies updated

### WordPress
- Use security plugin (Wordfence)
- Enable 2FA
- Regular updates
- Strong passwords
- Limit login attempts

## Support Resources

- Netlify: https://docs.netlify.com/
- Vercel: https://vercel.com/docs
- GitHub Pages: https://docs.github.com/pages
- WordPress: https://wordpress.org/support/
