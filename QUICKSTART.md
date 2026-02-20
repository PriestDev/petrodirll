# Petro-Drill WordPress Theme - Quick Start Guide

## Step 1: Install WordPress
If you haven't already, install WordPress on your server or local machine.

## Step 2: Transfer Theme Files
Upload the `petrodrill-theme` folder to:
```
/wp-content/themes/petrodrill-theme/
```

## Step 3: Copy Your Existing CSS
Copy your existing stylesheet from:
```
petrodrill-global.com/v2/templates/shaper_corporex/css/template.css
```

To the theme:
```
petrodrill-theme/assets/css/template.css
```

## Step 4: Copy Your Images
Copy your image assets from:
```
petrodrill-global.com/v2/images/
```

To:
```
petrodrill-theme/assets/images/
```

## Step 5: Activate Theme in WordPress
1. Log in to WordPress Admin Dashboard
2. Go to: Appearance → Themes
3. Find "Petro-Drill Global" theme
4. Click "Activate"

## Step 6: Configure Basic Settings
1. Go to: Settings → General
   - Set Site Title: "Petrodrill Global"
   - Set Tagline: "Oil & Gas Exploration Services"
   - Set Site URL: your domain

2. Go to: Settings → Reading
   - Select "A static page"
   - Set Home Page: Create and select "Home"
   - Set Posts Page: Create and select "Blog"

3. Go to: Settings → Permalink
   - Choose: "Post name" for clean URLs

## Step 7: Create Main Pages
Create these pages with the following templates:

### Home Page
- Title: "Home"
- Template: "Default Template"
- Status: Set as Static Homepage

### About Page
- Title: "About"
- Template: "About"
- Add your about content

### Services Page
- Title: "Services"
- Content: Your services overview
- Then add individual Service posts

### Exploration Page
- Title: "Exploration"
- Template: "Exploration"
- Add your exploration content

### Products Page
- Title: "Products"
- Add product information
- Then add individual Product posts

### Contact Page
- Title: "Contact"
- Template: "Contact"
- Add contact form content

### Careers Page
- Title: "Careers"
- Template: "Careers"
- Add careers/recruitment content

## Step 8: Create Navigation Menus
1. Go to: Appearance → Menus
2. Create a new menu called "Main Menu"
3. Add the following pages:
   - Home
   - About
   - Exploration
   - Services
   - Products
   - Careers
   - Contact Us

4. Under "Display location": Check "Main Menu"
5. Save Menu

Repeat for:
- Footer Menu
- Mobile Menu

## Step 9: Upload Logo
1. Go to: Appearance → Customize
2. Click: Site Identity
3. Upload your logo image (recommended: 280px × 80px)
4. Save

## Step 10: Add Services (Custom Post Type)
1. Go to: Services → Add New
2. Fill in:
   - Title: Service name
   - Content: Service description
   - Featured Image: Service image
   - Service Category: Select category
3. Publish

Repeat for each service.

## Step 11: Add Products (Custom Post Type)
1. Go to: Products → Add New
2. Fill in:
   - Title: Product name
   - Content: Product description
   - Featured Image: Product image
3. Publish

## Step 12: Configure Footer Widgets
1. Go to: Appearance → Widgets
2. Add widgets to the 4 footer areas:
   - Footer Area 1: Company Info
   - Footer Area 2: Quick Links
   - Footer Area 3: Resources
   - Footer Area 4: Newsletter

## Customization Tips

### Change Colors
Edit: `petrodrill-theme/assets/css/template.css`
Update CSS variables at the top:
```css
:root {
    --primary: #1e3a8a;
    --primary-light: #3b82f6;
    --secondary: #f59e0b;
    --dark: #1f2937;
}
```

### Change Fonts
Modify the Google Fonts import in `functions.php`

### Add Custom CSS
Use: WordPress Admin → Appearance → Customize → Additional CSS

### Modify Homepage
Edit: `petrodrill-theme/front-page.php`

### Add Custom Features
Create new template files using the format:
```
template-name-of-template.php
```

## Common Tasks

### Adding a Blog
1. Create a page called "Blog"
2. Set it as Posts Page in Settings → Reading
3. WordPress will auto-display blog posts

### Changing Page Content
Simply edit the page in WordPress Admin and update the content.

### Adding Team Members
1. Dashboard → Team Members → Add New
2. Add member info and photo
3. Publish

### Managing Site Redirect
After moving from static HTML to WordPress:
1. Point domain to WordPress installation
2. Set URL in Settings → General
3. Update any hardcoded links

## Troubleshooting

**CSS not loading?**
- Check that `petrodrill-theme/assets/css/template.css` exists
- Go to Appearance → Themes and re-activate theme
- Clear WordPress cache if using caching plugins

**Images not showing?**
- Ensure images are uploaded to: `petrodrill-theme/assets/images/`
- Check image paths in CSS
- Use WordPress Media Library for best results

**Menus not displaying?**
- Assign menus to locations: Appearance → Menus
- Check that menu items are published
- Verify menu walker in `includes/nav-walker.php`

**JavaScript not working?**
- Ensure `petrodrill-theme/assets/js/main.js` exists
- Check browser console for errors (F12)
- Verify jQuery is loaded (should be automatic in WordPress)

## Next Steps

1. Customize the homepage slider content
2. Add your company information
3. Set up forms for Contact page
4. Add team members and testimonials
5. Optimize images for web
6. Install SEO plugin (Yoast SEO)
7. Set up backups
8. Test on mobile devices

## Support Resources

- WordPress Documentation: https://developer.wordpress.org
- Theme Documentation: See README.md
- WordPress Plugin Directory: https://wordpress.org/plugins/
- Contact: support@petrodrillglobal.com

## Important Notes

- Always backup before making changes
- Test changes on staging first
- Update WordPress and plugins regularly
- Keep content organized
- Monitor site performance
- Use descriptive page/post titles for SEO

Happy website building! 🚀
