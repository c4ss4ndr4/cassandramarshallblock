# Installation Guide

## Quick Start

1. **Copy the entire `cassandramarshallblock` folder** to your WordPress plugins directory:
   ```
   /wp-content/plugins/cassandramarshallblock/
   ```

2. **Activate the plugin** in WordPress Admin → Plugins

3. **Build the assets** (if you want to modify the code):
   ```bash
   cd /wp-content/plugins/cassandramarshallblock/
   npm install
   npm run build
   ```

## What's Included

- ✅ **3 Custom Blocks**: Date Display, Notice, Callout
- ✅ **Built Assets**: Ready to use (no build required)
- ✅ **Shortcode**: `[current_date]` for dynamic dates
- ✅ **Modern Styling**: SCSS with animations and responsive design

## Usage

### In the Block Editor
1. Edit any page/post
2. Click "+" to add blocks
3. Search for "Date Display", "Notice", or "Callout"
4. Customize with sidebar controls

### Shortcode
Add dynamic dates anywhere: `[current_date format="F j, Y"]`

## Requirements

- WordPress 5.0+
- PHP 7.4+
- Modern browser with JavaScript enabled

## Support

This is a demonstration plugin for technical interviews. All code is production-ready and follows WordPress best practices.
