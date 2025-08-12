# Cassandra Marshall Custom Blocks

A WordPress plugin providing custom Gutenberg blocks built with React and modern development practices.

## Features

### Custom Blocks
- **Date Display Block** - Dynamic date with L-shaped border design and customizable formatting
- **Notice Block** - Rich text block with customizable colors and accent borders
- **Callout Block** - Gradient-styled callout with title, message, and accent color controls

### Technical Stack
- **React 18** with modern hooks and functional components
- **WordPress Block Editor API** for seamless Gutenberg integration
- **SCSS** with advanced animations and responsive design
- **Webpack** build system with @wordpress/scripts

## Installation

1. **Copy the plugin folder** to `/wp-content/plugins/cassandramarshallblock/`
2. **Activate the plugin** in WordPress admin
3. **Build the assets** (if needed):
   ```bash
   cd /wp-content/plugins/cassandramarshallblock/
   npm install
   npm run build
   ```

## Usage

### Adding Blocks
1. Edit any page/post in the WordPress editor
2. Click the "+" button to add blocks
3. Search for "Date Display", "Notice", or "Callout"
4. Customize using the sidebar controls

### Shortcode
Use the date shortcode anywhere: `[current_date format="F j, Y" show_time="1"]`

## Development

```bash
npm install
npm start    # Development mode with hot reload
npm run build # Production build
```

## Architecture

- **Plugin-based** - Works with any WordPress theme
- **Modular blocks** - Each block is self-contained
- **Modern React** - Functional components with hooks
- **Performance optimized** - Lazy loading, asset optimization

## Future Improvements

If given more time, I would continue to enhance the block customization capabilities:

### Enhanced Editor Controls
- **Typography controls** - Font family, size, weight, and line height options
- **Spacing controls** - Custom padding and margin controls for each block
- **Border controls** - Border width, style, and radius customization
- **Animation controls** - Hover effects, entrance animations, and transition timing
- **Layout controls** - Width, alignment, and responsive behavior options

### Advanced Features
- **Block patterns** - Pre-designed layouts and content templates
- **Block variations** - Multiple style variations for each block type
- **Conditional display** - Show/hide blocks based on user roles or page context
- **Dynamic content** - Integration with custom fields and external data sources
- **Accessibility enhancements** - ARIA labels, keyboard navigation, and screen reader support

### Developer Experience
- **Block documentation** - Inline help and usage examples
- **Custom block categories** - Better organization in the block inserter
- **Block templates** - Starter content for common use cases
- **Performance monitoring** - Block rendering time and optimization tools

## License

MIT License - Free to use and modify.
