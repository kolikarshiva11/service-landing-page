# Packers And Movers - Service Landing Page

A professional, responsive landing page for a Packers And Movers service company built with HTML, CSS, and MDB (Material Design for Bootstrap).

## Features

- **Responsive Design**: Fully mobile-friendly layout that adapts to all screen sizes
- **Modern UI**: Clean and professional design using MDB components
- **SEO Optimized**: Proper meta tags and semantic HTML structure
- **Smooth Animations**: Engaging animations for better user experience
- **Contact Form**: Functional contact form with validation
- **6 Service Cards**: Showcasing various relocation services

## Sections Included

1. **Header/Navbar**: Fixed navigation with smooth scrolling
2. **Hero Section**: Eye-catching hero with call-to-action
3. **Services Section**: 6 service cards with hover effects
4. **Contact Form**: User-friendly form with required fields
5. **Footer**: Comprehensive footer with contact info and links

## Services Featured

- Household Shifting
- Office Relocation
- Vehicle Transportation
- Packing Services
- Warehousing
- International Moving

## Technologies Used

- **HTML5**: Semantic markup
- **CSS3**: Custom styling with CSS variables
- **MDB (Material Design for Bootstrap)**: UI framework
- **Font Awesome**: Icons
- **Google Fonts**: Poppins font family
- **JavaScript**: Interactive features and animations

## How to Use

1. **Open the file**: Simply open `index.html` in any modern web browser
2. **No build process required**: The page is ready to use as-is
3. **No dependencies needed**: All libraries are loaded via CDN

## Customization

### Changing Colors
Edit the CSS variables in the `:root` section:
```css
:root {
    --primary-color: #ff6b35;
    --secondary-color: #2c3e50;
    --accent-color: #27ae60;
    --light-bg: #f8f9fa;
}
```

### Updating Contact Information
Edit the contact details in the footer section:
- Phone number
- Email address
- Physical address

### Modifying Services
Add or remove service cards in the Services Section by duplicating or removing the card HTML structure.

## Form Functionality

The contact form includes:
- Name field (required)
- Phone number with 10-digit validation (required)
- Email field (required)
- Service selection dropdown (required)
- Additional details message (optional)

Currently, the form shows an alert on submission. To connect to a backend, replace the JavaScript form handler with your preferred API integration.

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Deployment Options

### Static Hosting
Deploy to any static hosting service:
- Netlify
- Vercel
- GitHub Pages
- AWS S3

### WordPress Integration
To use with WordPress:
1. Create a custom page template
2. Copy the HTML content
3. Adjust paths for WordPress theme structure
4. Integrate with WordPress contact form plugins

## File Structure

```
service-landing-page/
├── index.html          # Main landing page
└── README.md          # This file
```

## Performance

- Optimized images with lazy loading
- Minified external libraries via CDN
- CSS animations with hardware acceleration
- Efficient JavaScript with event delegation

## Accessibility

- Semantic HTML elements
- ARIA labels where needed
- Keyboard navigation support
- High contrast colors
- Responsive font sizes

## License

This project is free to use and modify for your Packers And Movers business.

## Support

For any issues or questions, please contact the development team.

---

**Note**: This landing page uses MDB (Material Design for Bootstrap) as requested, instead of Tailwind CSS.
