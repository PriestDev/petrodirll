# Petro-Drill WordPress Theme - Configuration Guide

## Theme Settings & Customization

### 1. Logo & Site Identity

**Where to set:**
- WordPress Admin → Appearance → Customize → Site Identity

**Options:**
- Site Title: Your company name
- Tagline: Short company slogan
- Logo: Upload your logo
- Site Icon: Favicon (16x16, 32x32, or 192x192px)

**Logo Styling:**
The logo displays at 280px × 80px by default.
To change size, edit `template.css`:
```css
#sp-logo .logo {
    width: 280px !important;       /* Adjust width */
    height: 80px !important;       /* Adjust height */
}
```

### 2. Colors & Styling

**Edit Colors:**
File: `petrodrill-theme/assets/css/template.css`

CSS Variables (at top of file):
```css
:root {
    --primary: #1e3a8a;           /* Main brand color (blue) */
    --primary-light: #3b82f6;     /* Lighter brand color */
    --secondary: #f59e0b;         /* Accent color (amber) */
    --dark: #1f2937;              /* Dark text color */
    --gray-light: #f3f4f6;        /* Light backgrounds */
    --white: #ffffff;             /* White */
}
```

**Where colors are used:**
- Primary: Headers, links, buttons
- Primary Light: Hover states, gradients
- Secondary: Accents, highlights, underlines
- Dark: Text, backgrounds
- Gray Light: Card backgrounds
- White: Text on dark backgrounds

### 3. Typography

**Fonts:**
- Headings: Raleway (imported from Google Fonts)
- Body Text: Raleway
- Monospace: System default

**Change Font:**
Edit in `functions.php`, line with Google Fonts:
```php
wp_enqueue_style( 'google-fonts-raleway', 'https://fonts.googleapis.com/css?family=Raleway:300,400,700', array(), null );
```

Start with: `https://fonts.googleapis.com/css?family=YourFont:300,400,600,700`

### 4. Spacing & Layout

**Container Width:**
- Max width: 1200px
- Location: `template.css`

```css
.container {
    max-width: 1200px !important;
    padding: 0 40px !important;    /* Default side padding */
}

/* Responsive padding */
@media (max-width: 992px) {
    .container { padding: 0 30px !important; }
}

@media (max-width: 768px) {
    .container { padding: 0 24px !important; }
}

@media (max-width: 600px) {
    .container { padding: 0 16px !important; }
}
```

### 5. Homepage Slider

**Edit Slider Content:**
File: `petrodrill-theme/front-page.php`

Find section: `<div class="slider-track" id="sliderTrack">`

Add/edit slides:
```html
<div class="slider-slide slide-X">
    <div class="slide-content">
        <h2 class="slide-title">Your Title</h2>
        <p class="slide-text">Your description</p>
        <a href="#" class="slide-btn">Button Text</a>
    </div>
</div>
```

**Customize Styling:**
Edit in `template.css`:
```css
#sp-slider-wrapper {
    /* Slider height, background, etc. */
}

.slider-slide {
    /* Slide content styling */
}
```

### 6. Footer Content

**Edit Footer Text:**
WordPress Admin → Appearance → Customize → Footer

Or edit in `footer.php`:
```php
<?php echo esc_html( get_theme_mod( 'copyright_text', 'Your copyright text' ) ); ?>
```

**Add Footer Widgets:**
1. WordPress Admin → Appearance → Widgets
2. Add content to Footer Areas 1-4
3. Widget types supported: Text, Links, Recent Posts, Categories, etc.

### 7. Custom Post Types

**Services:**
- Type: `service`
- Archive: `/services/`
- Add via: WordPress Admin → Services → Add New
- Fields: Title, Description, Featured Image, Category

**Products:**
- Type: `product`
- Archive: `/products/`
- Add via: WordPress Admin → Products → Add New
- Fields: Title, Description, Featured Image, Category

**Team Members:**
- Type: `team`
- Archive: `/team/`
- Add via: WordPress Admin → Team Members → Add New
- Fields: Name, Bio, Photo

**Testimonials:**
- Type: `testimonial`
- Archive: `/testimonials/`
- Add via: WordPress Admin → Testimonials → Add New
- Fields: Client name, Testimonial text, Photo

### 8. Custom Menus

**Create Menus:**
WordPress Admin → Appearance → Menus

**Menu Locations:**
1. **Main Menu** - Top navigation
2. **Footer Menu** - Bottom footer links
3. **Mobile Menu** - Mobile navigation

**Menu Settings:**
- Add pages, posts, categories, links
- Organize with drag & drop
- Add custom links
- Set as primary menu

### 9. Navigation Styling

**Mobile Menu Toggle Button:**
Shows on screens smaller than 768px

**Custom Menu Walker:**
File: `petrodrill-theme/includes/nav-walker.php`

Handles menu rendering and active states.

### 10. Responsive Breakpoints

Your theme uses these breakpoints:
- **Large Screens**: 1200px+
- **Tablets**: 768px - 1199px
- **Small Tablets**: 600px - 767px
- **Mobile**: Below 600px

Edit media queries in `template.css` to adjust.

### 11. Custom CSS

**Add Custom Styles:**
Two methods:

**Method 1: Via WordPress Admin**
1. Appearance → Customize → Additional CSS
2. Add your CSS
3. Save

**Method 2: Edit Theme Files**
Edit: `petrodrill-theme/assets/css/template.css`
Add at bottom before closing `}`

### 12. Page Templates

**Available Templates:**
- Default Template (posts/pages)
- About (about pages)
- Services (services listing)
- Front Page (homepage)

**Use Template:**
1. Create/Edit Page
2. Right side: Page Attributes
3. Template dropdown: Select template
4. Publish

### 13. Featured Images

**Set Featured Images:**
1. Edit Post/Page
2. Right side: Featured Image panel
3. Upload or select image
4. Set as featured
5. Publish

**Image Sizes:**
- Thumbnail: 150x150px
- Medium: 300x300px
- Large: 1024x1024px
- Full: Original size

### 14. Social Media Links

**Edit Social Icons:**
File: `petrodrill-theme/header.php`

Find:
```html
<ul class="social-icons">
    <li><a target="_blank" href="LINK">...
```

Update URLs and add/remove icons.

### 15. Breadcrumbs

Automatically display:
- On all pages except home
- Shows: Home > Current Page

Edit styling in `template.css`:
```css
#sp-breadcrumb-wrapper {
    /* Breadcrumb styling */
}
```

### 16. SEO Configuration

**Best Practices:**
1. Use descriptive page titles
2. Add meta descriptions
3. Use proper heading hierarchy (H1, H2, H3)
4. Add alt text to images
5. Use SEO plugin (Yoast SEO recommended)

**Install Yoast SEO:**
1. Plugins → Add New
2. Search: "Yoast SEO"
3. Install & Activate
4. Configure in Admin

### 17. Performance Tips

1. **Optimize Images:**
   - Use correct file formats (JPG for photos, PNG for graphics)
   - Compress before uploading
   - Use descriptive filenames

2. **Cache:**
   - Install: WP Super Cache or W3 Total Cache
   - Enable caching for faster loading

3. **Minify CSS/JS:**
   - Use: Autoptimize plugin
   - Automatically minifies assets

4. **CDN:**
   - Use: Cloudflare Free
   - Distribute content globally

### 18. Security Settings

1. **Keep Updated:**
   - WordPress updates
   - Plugin updates
   - Theme updates

2. **Backup:**
   - Use: UpdraftPlus
   - Or: Manual backups via cPanel

3. **Strong Passwords:**
   - Admin password: Long & complex
   - User passwords: Different for each user

4. **Security Plugin:**
   - Install: Wordfence Security
   - Protects against attacks

### 19. Contact Forms

**Add Contact Form:**
1. Install: WPForms or Contact Form 7
2. Plugins → Add New
3. Create form
4. Add shortcode to Contact page

### 20. Maintenance

**Regular Tasks:**
- Check for updates weekly
- Review comments
- Monitor site performance
- Update backups
- Test website on multiple devices
- Check broken links

## Quick Customization Checklist

- [ ] Set site title and tagline
- [ ] Upload logo
- [ ] Choose color scheme
- [ ] Create main pages
- [ ] Set up navigation menus
- [ ] Add footer content
- [ ] Configure footer widgets
- [ ] Add services/products
- [ ] Set up contact form
- [ ] Install SEO plugin
- [ ] Configure backup
- [ ] Test on mobile
- [ ] Set up analytics

## Support

For issues or questions:
- Review README.md
- Check WordPress Documentation
- Contact: support@petrodrillglobal.com

## Resources

- WordPress Theme Development: https://developer.wordpress.org/themes/
- CSS Variables Reference: https://developer.mozilla.org/en-US/docs/Web/CSS/--*
- Font Awesome Icons: https://fontawesome.com/icons
- Google Fonts: https://fonts.google.com/

Happy customizing! 🎨
